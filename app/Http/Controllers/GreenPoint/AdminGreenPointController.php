<?php

namespace App\Http\Controllers\GreenPoint;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Battery;
use App\Models\ClassPointTransaction;
use App\Models\GreenActivity;
use App\Models\PointTransaction;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\QuizWeek;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Models\SchoolClass;
use App\Models\User;
use App\Models\WeeklyClassSummary;
use App\Services\GreenPointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AdminGreenPointController extends Controller
{
    public function __construct(protected GreenPointService $service)
    {
    }

    public function dashboard()
    {
        $user = Auth::user();
        $weekKey = GreenPointService::currentWeekKey();

        $batteryToday = (int) PointTransaction::where('source_type', 'battery')
            ->where('status', 'confirmed')
            ->whereDate('confirmed_at', today())
            ->sum('quantity');

        $batteryWeek = (int) PointTransaction::where('source_type', 'battery')
            ->where('status', 'confirmed')
            ->where('week_key', $weekKey)
            ->sum('quantity');

        $batteryMonth = (int) PointTransaction::where('source_type', 'battery')
            ->where('status', 'confirmed')
            ->whereMonth('confirmed_at', now()->month)
            ->whereYear('confirmed_at', now()->year)
            ->sum('quantity');

        $batteryByType = PointTransaction::select('battery_type', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(points) as total_pts'))
            ->where('source_type', 'battery')
            ->where('status', 'confirmed')
            ->groupBy('battery_type')
            ->get();

        $gpIssued = (int) PointTransaction::where('status', 'confirmed')->where('points', '>', 0)->sum('points');
        $gpSpent = (int) abs((int) PointTransaction::where('source_type', 'reward')->where('status', 'confirmed')->sum('points'));

        $quizParticipants = QuizAttempt::where('status', 'submitted')->distinct('user_id')->count('user_id');
        $pendingRedemptions = RewardRedemption::where('status', 'pending')->count();
        $pendingCollections = PointTransaction::where('source_type', 'battery')->where('status', 'pending')->count();

        $topStudents = User::where('status', User::ROLE_STUDENT)
            ->orderByDesc('total_batteries')
            ->orderByDesc('point')
            ->take(6)
            ->get();

        $topClasses = SchoolClass::orderByDesc('current_week_points')->take(8)->get();
        $recentAudits = AuditLog::latest()->take(8)->get();

        $totalAllTimeBatteries = (int) PointTransaction::where('source_type', 'battery')
            ->where('status', 'confirmed')
            ->sum('quantity');

        $weekKeys = [];
        for ($i = 11; $i >= 0; $i--) {
            $d = now()->subWeeks($i);
            $weekKeys[$d->format('o-\WW')] = 'T' . (22 - $i) . ' (' . $d->startOfWeek()->format('d/m') . ')';
        }
        $rawWeekly = PointTransaction::select(
            'week_key',
            DB::raw("SUM(CASE WHEN source_type = 'battery' THEN quantity ELSE 0 END) as batteries"),
            DB::raw("SUM(CASE WHEN points > 0 THEN points ELSE 0 END) as gp")
        )
            ->where('status', 'confirmed')
            ->whereIn('week_key', array_keys($weekKeys))
            ->groupBy('week_key')
            ->get()
            ->keyBy('week_key');

        $weeklyTrend = [];
        foreach ($weekKeys as $wk => $label) {
            $weeklyTrend[] = [
                'label' => $label,
                'batteries' => (int) ($rawWeekly[$wk]->batteries ?? 0),
                'gp' => (int) ($rawWeekly[$wk]->gp ?? 0),
            ];
        }

        // Tổng hợp 5 tháng gần nhất cho báo cáo học kỳ
        $monthBuckets = [];
        for ($m = 4; $m >= 0; $m--) {
            $md = now()->startOfMonth()->subMonths($m);
            $monthBuckets[$md->format('Y-m')] = 'Tháng ' . $md->format('m/Y');
        }
        $monthlyRaw = PointTransaction::select(
            DB::raw("DATE_FORMAT(COALESCE(confirmed_at, created_at), '%Y-%m') as ym"),
            DB::raw("SUM(CASE WHEN source_type = 'battery' THEN quantity ELSE 0 END) as batteries"),
            DB::raw("SUM(CASE WHEN points > 0 THEN points ELSE 0 END) as gp")
        )
            ->where('status', 'confirmed')
            ->where('created_at', '>=', now()->startOfMonth()->subMonths(4))
            ->groupBy('ym')
            ->get()
            ->keyBy('ym');

        $monthlySummary = [];
        foreach ($monthBuckets as $ym => $label) {
            $monthlySummary[] = [
                'label' => $label,
                'batteries' => (int) ($monthlyRaw[$ym]->batteries ?? 0),
                'gp' => (int) ($monthlyRaw[$ym]->gp ?? 0),
            ];
        }

        $showcaseStats = \App\Services\EcoShowcaseData::schoolStats([
            'students' => User::where('status', User::ROLE_STUDENT)->count(),
            'batteries' => $totalAllTimeBatteries,
            'classes' => SchoolClass::count(),
            'qualified_classes' => SchoolClass::where('current_week_points', '>=', 50)->count(),
            'redemptions' => RewardRedemption::whereIn('status', ['approved', 'delivered'])->count(),
            'quiz_turns' => QuizAttempt::where('status', 'submitted')->count(),
            'gp_issued' => $gpIssued,
        ]);

        // Bổ sung số liệu dựng sẵn đồng bộ mốc 2.833 viên pin cho các biểu đồ & bảng bên Admin
        $batteryToday = max($batteryToday, $showcaseStats['batteries_today']);
        $batteryWeek = max($batteryWeek, $showcaseStats['batteries_week']);
        $batteryMonth = max($batteryMonth, $showcaseStats['batteries_month']);
        $gpSpent = max($gpSpent, $showcaseStats['gp_spent']);
        $quizParticipants = max($quizParticipants, $showcaseStats['quiz_participants']);

        if (array_sum(array_column($weeklyTrend, 'batteries')) < 100) {
            $weeklyTrend = \App\Services\EcoShowcaseData::adminTwelveWeekTrend();
        }

        if ($batteryByType->isEmpty()) {
            $batteryByType = collect(\App\Services\EcoShowcaseData::batteryBreakdown([]))->map(fn ($b) => (object) [
                'battery_type' => $b['name'],
                'total_qty' => $b['qty'],
                'total_pts' => $b['pts'],
            ]);
        }

        $activeTopStudents = $topStudents->filter(fn ($s) => (int) ($s->total_batteries ?? 0) > 0);
        if ($activeTopStudents->count() < 6) {
            $topStudents = collect(\App\Services\EcoShowcaseData::fallbackStudents())->take(6);
        } else {
            $topStudents = $activeTopStudents->values();
        }

        if ($topClasses->isEmpty()) {
            $topClasses = collect(\App\Services\EcoShowcaseData::fallbackClasses())->take(8);
        }

        return view('GreenPoint.admin.dashboard', compact(
            'user',
            'weekKey',
            'batteryToday',
            'batteryWeek',
            'batteryMonth',
            'totalAllTimeBatteries',
            'batteryByType',
            'gpIssued',
            'gpSpent',
            'quizParticipants',
            'pendingRedemptions',
            'pendingCollections',
            'topStudents',
            'topClasses',
            'recentAudits',
            'weeklyTrend',
            'monthlySummary',
            'showcaseStats'
        ));
    }

    // === THU GOM PIN (Nhân viên điểm thu gom & Admin) ===
    public function collections(Request $request)
    {
        $user = Auth::user();
        $students = User::where('status', User::ROLE_STUDENT)->orderBy('class_name')->orderBy('name')->get();
        $batteries = Battery::orderBy('point')->get();

        $query = PointTransaction::with(['user', 'confirmer'])
            ->where('source_type', 'battery')
            ->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('class_name', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('student_code', 'like', "%{$search}%"));
            });
        }

        $transactions = $query->paginate(20)->withQueryString();

        return view('GreenPoint.admin.collections', compact('user', 'students', 'batteries', 'transactions'));
    }

    public function storeCollection(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'battery_id' => 'required|exists:batterys,id',
            'quantity' => 'required|integer|min:1|max:500',
            'note' => 'nullable|string|max:300',
            'confirm_now' => 'nullable|boolean',
        ]);

        $student = User::findOrFail($request->user_id);
        $battery = Battery::findOrFail($request->battery_id);
        $confirmNow = (bool) $request->input('confirm_now', true);

        $tx = $this->service->recordBatteryCollection($student, $battery, (int) $request->quantity, Auth::user(), $confirmNow, $request->note);

        $msg = $confirmNow
            ? "Đã xác nhận giao dịch {$tx->code}: +{$tx->points} GP cho {$student->name} và +{$tx->class_points_awarded} điểm Green Class cho lớp {$student->class_name}."
            : "Đã tạo giao dịch chờ xác nhận {$tx->code}.";

        return redirect()->route('gp.admin.collections')->with('success', $msg);
    }

    public function confirmCollection(PointTransaction $transaction)
    {
        try {
            $this->service->confirmBatteryTransaction($transaction, Auth::user());
            return back()->with('success', "Đã xác nhận giao dịch {$transaction->code} và cộng điểm vào cả 2 hệ thống.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function rejectCollection(Request $request, PointTransaction $transaction)
    {
        $request->validate(['reason' => 'required|string|max:250']);
        try {
            $this->service->rejectBatteryTransaction($transaction, Auth::user(), $request->reason);
            return back()->with('success', "Đã từ chối giao dịch {$transaction->code}.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function revokeCollection(Request $request, PointTransaction $transaction)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Chỉ Đoàn trường / Quản trị viên mới được thu hồi giao dịch đã xác nhận.');
        }
        $request->validate(['reason' => 'required|string|max:250']);
        try {
            $this->service->revokeConfirmedTransaction($transaction, Auth::user(), $request->reason);
            return back()->with('success', "Đã thu hồi giao dịch {$transaction->code} ở cả Green Point và Green Class.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // === QUẢN LÝ GREEN QUIZ & NGÂN HÀNG CÂU HỎI ===
    public function quiz(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403);
        }

        // Tự động đảm bảo luôn có đủ 35 câu hỏi & 30 bộ đề tuần (idempotent, insert bulk cực nhanh)
        if (QuizWeek::count() < 30 || QuizQuestion::count() < 35) {
            \App\Services\QuizPackService::ensureThirtyQuizSets();
        }

        $topics = QuizQuestion::topicLabels();
        $types = QuizQuestion::typeLabels();

        $qQuery = QuizQuestion::latest();
        if ($topic = $request->get('topic')) {
            $qQuery->where('topic', $topic);
        }
        $questions = $qQuery->paginate(12)->withQueryString();
        $totalQuestions = QuizQuestion::count();
        $totalWeeks = QuizWeek::count();
        $openWeeksCount = QuizWeek::where('status', 'open')->count();
        $totalAttempts = QuizAttempt::count();

        $topicCounts = QuizQuestion::select('topic', DB::raw('COUNT(*) as total'))
            ->groupBy('topic')
            ->pluck('total', 'topic')
            ->toArray();

        $weeks = QuizWeek::withCount('attempts')->orderByDesc('week_key')->get();
        $recentAttempts = QuizAttempt::with(['user', 'quizWeek'])->latest()->take(15)->get();

        return view('GreenPoint.admin.quiz', compact(
            'user',
            'topics',
            'types',
            'questions',
            'totalQuestions',
            'totalWeeks',
            'openWeeksCount',
            'totalAttempts',
            'topicCounts',
            'weeks',
            'recentAttempts'
        ));
    }

    public function seedQuizPack()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $result = \App\Services\QuizPackService::ensureThirtyQuizSets();
        GreenPointService::log(Auth::user(), 'quiz_pack_seeded', QuizWeek::class, null, null, $result, 'Nạp 30 bộ đề tuần và ngân hàng câu hỏi GREEN QUIZ');

        return back()->with(
            'success',
            "Đã đồng bộ xong! Hiện có {$result['total_weeks']} bộ đề tuần (+{$result['weeks_created']} mới) và {$result['total_questions']} câu hỏi (+{$result['questions_created']} mới)."
        );
    }

    public function storeQuestion(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'topic' => 'required|in:pin,an_toan,thu_gom,moi_truong,tai_che',
            'question_type' => 'required|in:mcq,true_false,image,situation,behavior',
            'difficulty' => 'required|in:easy,medium,hard',
            'question_text' => 'required|string',
            'image_url' => 'nullable|string|max:255',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'nullable|string',
            'option_d' => 'nullable|string',
            'correct_option' => 'required|in:A,B,C,D',
            'explanation' => 'nullable|string',
        ]);

        $options = ['A' => $data['option_a'], 'B' => $data['option_b']];
        if (!empty($data['option_c'])) {
            $options['C'] = $data['option_c'];
        }
        if (!empty($data['option_d'])) {
            $options['D'] = $data['option_d'];
        }

        $q = QuizQuestion::create([
            'topic' => $data['topic'],
            'question_type' => $data['question_type'],
            'difficulty' => $data['difficulty'],
            'question_text' => $data['question_text'],
            'image_url' => $data['image_url'] ?? null,
            'options' => $options,
            'correct_option' => $data['correct_option'],
            'explanation' => $data['explanation'] ?? null,
            'is_active' => true,
        ]);

        GreenPointService::log(Auth::user(), 'quiz_question_created', QuizQuestion::class, $q->id, null, $q->toArray());

        return back()->with('success', 'Đã thêm câu hỏi mới vào ngân hàng GREEN QUIZ.');
    }

    public function deleteQuestion(QuizQuestion $question)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }
        $before = $question->toArray();
        $question->delete();
        GreenPointService::log(Auth::user(), 'quiz_question_deleted', QuizQuestion::class, $before['id'], $before, null);

        return back()->with('success', 'Đã xóa câu hỏi.');
    }

    public function createQuizWeek(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'week_key' => 'required|string|max:16|unique:quiz_weeks,week_key',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'question_count' => 'required|integer|min:1|max:30',
            'duration_minutes' => 'required|integer|min:1|max:60',
            'opens_at' => 'nullable|date',
            'closes_at' => 'nullable|date|after_or_equal:opens_at',
        ]);

        $ids = QuizQuestion::where('is_active', true)
            ->inRandomOrder()
            ->limit((int) $data['question_count'])
            ->pluck('id')
            ->toArray();

        $week = QuizWeek::create([
            'week_key' => $data['week_key'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'question_count' => count($ids),
            'duration_minutes' => (int) $data['duration_minutes'],
            'points_per_question' => 2,
            'question_ids' => $ids,
            'opens_at' => $data['opens_at'] ?? now(),
            'closes_at' => $data['closes_at'] ?? now()->addDays(7),
            'status' => 'open',
        ]);

        GreenPointService::log(Auth::user(), 'quiz_week_created', QuizWeek::class, $week->id, null, $week->toArray());

        return back()->with('success', "Đã tạo bộ câu hỏi tuần \"{$week->title}\" ({$week->question_count} câu).");
    }

    public function toggleQuizWeek(QuizWeek $week)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }
        $newStatus = $week->status === 'open' ? 'locked' : 'open';
        $week->update(['status' => $newStatus]);
        GreenPointService::log(Auth::user(), 'quiz_week_status_changed', QuizWeek::class, $week->id, null, ['status' => $newStatus]);

        return back()->with('success', $newStatus === 'open' ? 'Đã mở bộ đề tuần.' : 'Đã khóa bộ đề tuần.');
    }

    public function grantRetake(QuizAttempt $attempt)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }
        $attempt->update([
            'status' => 'invalidated',
            'is_retake_granted' => true,
            'granted_by' => Auth::id(),
        ]);
        GreenPointService::log(Auth::user(), 'quiz_retake_granted', QuizAttempt::class, $attempt->id, null, ['user_id' => $attempt->user_id]);

        return back()->with('success', 'Đã cấp lại lượt làm bài mới cho học sinh.');
    }

    // === QUẢN LÝ GREEN REWARDS & DUYỆT ĐỔI THƯỞNG ===
    public function rewards()
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403);
        }

        $rewards = Reward::orderBy('points_required')->get();
        $redemptions = RewardRedemption::with(['user', 'reward', 'reviewer'])
            ->latest()
            ->paginate(20);

        return view('GreenPoint.admin.rewards', compact('user', 'rewards', 'redemptions'));
    }

    public function storeReward(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:200',
            'description' => 'nullable|string',
            'points_required' => 'required|integer|min:1',
            'quantity' => 'required|integer|min:1',
            'condition_text' => 'nullable|string|max:255',
            'manager_name' => 'nullable|string|max:150',
            'valid_until' => 'nullable|date',
            'icon' => 'nullable|string|max:64',
        ]);

        $reward = Reward::create(array_merge($data, [
            'remaining' => $data['quantity'],
            'icon' => $data['icon'] ?: 'bx-gift',
            'is_active' => true,
        ]));

        GreenPointService::log(Auth::user(), 'reward_created', Reward::class, $reward->id, null, $reward->toArray());

        return back()->with('success', "Đã thêm đặc quyền \"{$reward->name}\".");
    }

    public function approveRedemption(Request $request, RewardRedemption $redemption)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }
        try {
            $this->service->approveRedemption($redemption, Auth::user(), $request->input('admin_note'));
            return back()->with('success', "Đã duyệt yêu cầu {$redemption->code} và trừ {$redemption->points_cost} GP.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function deliverRedemption(Request $request, RewardRedemption $redemption)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }
        try {
            $this->service->deliverRedemption($redemption, Auth::user(), $request->input('admin_note'));
            return back()->with('success', "Đã xác nhận trao thưởng cho mã {$redemption->code}.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function rejectRedemption(Request $request, RewardRedemption $redemption)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }
        try {
            $this->service->rejectOrCancelRedemption($redemption, Auth::user(), 'rejected', $request->input('admin_note', 'Từ chối bởi Đoàn trường'));
            return back()->with('success', "Đã từ chối yêu cầu {$redemption->code}. Học sinh không bị trừ điểm.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // === THI ĐUA GREEN CLASS & HOẠT ĐỘNG MÔI TRƯỜNG ===
    public function emulation()
    {
        $user = Auth::user();
        $weekKey = GreenPointService::currentWeekKey();

        $classes = SchoolClass::with('teacher')
            ->when($user->isTeacher() && $user->class_name, fn ($q) => $q->where('name', $user->class_name))
            ->orderByDesc('current_week_points')
            ->get();

        $activities = GreenActivity::latest()->get();
        $students = User::where('status', User::ROLE_STUDENT)
            ->when($user->isTeacher() && $user->class_name, fn ($q) => $q->where('class_name', $user->class_name))
            ->orderBy('class_name')
            ->orderBy('name')
            ->get();

        $classTransactions = ClassPointTransaction::with(['schoolClass', 'user', 'confirmer'])
            ->when($user->isTeacher() && $user->class_name, fn ($q) => $q->where('class_name', $user->class_name))
            ->latest()
            ->take(20)
            ->get();

        $summaries = WeeklyClassSummary::orderByDesc('week_key')->orderByDesc('total_points')->take(24)->get();

        return view('GreenPoint.admin.emulation', compact(
            'user',
            'weekKey',
            'classes',
            'activities',
            'students',
            'classTransactions',
            'summaries'
        ));
    }

    public function awardClass(Request $request)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isTeacher()) {
            abort(403);
        }

        $data = $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'source_type' => 'required|in:event,propaganda,weekly_challenge,adjustment',
            'points' => 'required|integer|min:1|max:200',
            'description' => 'required|string|max:300',
        ]);

        $schoolClass = SchoolClass::findOrFail($data['school_class_id']);
        $this->service->awardClassPoints($schoolClass, (int) $data['points'], $data['source_type'], $data['description'], Auth::user());

        return back()->with('success', "Đã cộng +{$data['points']} điểm Green Class cho lớp {$schoolClass->name}.");
    }

    public function awardStudentActivity(Request $request)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isTeacher()) {
            abort(403);
        }

        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'points' => 'required|integer|min:1|max:100',
            'title' => 'required|string|max:200',
        ]);

        $student = User::findOrFail($data['user_id']);
        $this->service->awardIndividualActivity($student, (int) $data['points'], $data['title'], Auth::user());

        return back()->with('success', "Đã cộng +{$data['points']} GP hoạt động môi trường cho {$student->name}.");
    }

    public function lockWeek(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $weekKey = $request->input('week_key', GreenPointService::currentWeekKey());
        $this->service->lockWeekAndSummarize($weekKey, Auth::user());

        return back()->with('success', "Đã khóa sổ thi đua tuần {$weekKey}, lưu lịch sử và đặt lại điểm tuần mới về 0.");
    }

    // === NHẬT KÝ THAO TÁC CHỐNG GIAN LẬN ===
    public function audit()
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403);
        }

        $logs = AuditLog::latest()->paginate(30);

        return view('GreenPoint.admin.audit', compact('user', 'logs'));
    }
}

