<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Battery;
use App\Models\GreenActivity;
use App\Models\PointTransaction;
use App\Models\QuizAttempt;
use App\Models\QuizWeek;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\EcoShowcaseData;
use App\Services\GreenPointService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class HomeControllerUser extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $title = 'GREEN POINT – Hệ sinh thái Trường học Xanh';
        $weekKey = GreenPointService::currentWeekKey();

        $batteries = collect();
        $topClasses = collect();
        $topStudents = collect();
        $featuredRewards = collect();
        $activeQuiz = null;
        $activities = collect();
        $liveFeed = collect();
        $dbMonthly = [];
        $batteryRows = collect();
        $dbCounts = [];

        $recentTransactions = collect();
        $weeklyQuizAttempt = null;
        $userClass = null;
        $affordableRewardsCount = 0;

        try {
            $batteries = Battery::orderBy('point')->get();
            $topClasses = SchoolClass::with('teacher')->orderByDesc('current_week_points')->take(8)->get();
            $topStudents = User::where('status', User::ROLE_STUDENT)
                ->orderByDesc('total_batteries')
                ->orderByDesc('point')
                ->take(6)
                ->get();

            $featuredRewards = Reward::where('is_active', true)->orderBy('points_required')->take(4)->get();
            $activeQuiz = QuizWeek::where('week_key', $weekKey)->where('status', 'open')->first()
                ?? QuizWeek::where('status', 'open')->latest()->first();
            $activities = GreenActivity::where('status', 'active')->orderBy('activity_date')->take(3)->get();

            $liveFeed = PointTransaction::with('user')
                ->where('status', 'confirmed')
                ->latest('confirmed_at')
                ->take(7)
                ->get();

            $start9Months = now()->startOfMonth()->subMonths(8);
            $monthlyRaw = PointTransaction::select(
                DB::raw("DATE_FORMAT(COALESCE(confirmed_at, created_at), '%Y-%m') as ym"),
                DB::raw("SUM(CASE WHEN source_type = 'battery' THEN quantity ELSE 0 END) as batteries"),
                DB::raw("SUM(CASE WHEN points > 0 THEN points ELSE 0 END) as gp")
            )
                ->where('status', 'confirmed')
                ->where('created_at', '>=', $start9Months)
                ->groupBy('ym')
                ->get();

            foreach ($monthlyRaw as $row) {
                $dbMonthly[$row->ym] = ['batteries' => (int) $row->batteries, 'gp' => (int) $row->gp];
            }

            $batteryRows = PointTransaction::select('battery_type', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(points) as total_pts'))
                ->where('source_type', 'battery')
                ->where('status', 'confirmed')
                ->groupBy('battery_type')
                ->get();

            $dbCounts = [
                'students' => User::where('status', User::ROLE_STUDENT)->count(),
                'batteries' => (int) PointTransaction::where('source_type', 'battery')->where('status', 'confirmed')->sum('quantity'),
                'classes' => SchoolClass::count(),
                'qualified_classes' => SchoolClass::where('current_week_points', '>=', 50)->count(),
                'redemptions' => RewardRedemption::whereIn('status', ['approved', 'delivered'])->count(),
                'quiz_turns' => QuizAttempt::where('status', 'submitted')->count(),
                'gp_issued' => (int) PointTransaction::where('status', 'confirmed')->where('points', '>', 0)->sum('points'),
            ];

            if ($user) {
                $recentTransactions = PointTransaction::where('user_id', $user->id)->latest()->take(6)->get();
                if ($activeQuiz) {
                    $weeklyQuizAttempt = QuizAttempt::where('quiz_week_id', $activeQuiz->id)
                        ->where('user_id', $user->id)
                        ->where('status', 'submitted')
                        ->latest()
                        ->first();
                }
                if ($user->class_name) {
                    $userClass = SchoolClass::where('name', $user->class_name)->first();
                }
                $affordableRewardsCount = Reward::where('is_active', true)
                    ->where('remaining', '>', 0)
                    ->where('points_required', '<=', $user->point)
                    ->count();
            }
        } catch (Throwable $e) {
            // Nếu DB mới khởi tạo chưa migrate xong trong vài giây đầu, vẫn hiển thị trọn bộ dữ liệu mẫu mượt mà
        }

        $stats = EcoShowcaseData::schoolStats($dbCounts);
        $monthlyTrend = EcoShowcaseData::nineMonthTrend($dbMonthly);
        $batteryBreakdown = EcoShowcaseData::batteryBreakdown($batteryRows);

        if ($topClasses->isEmpty()) {
            $topClasses = collect(EcoShowcaseData::fallbackClasses())->take(8);
        }

        $activeRealStudents = $topStudents->filter(fn ($s) => (int) ($s->total_batteries ?? 0) > 0);
        if ($activeRealStudents->count() < 6) {
            $existingNames = $activeRealStudents->pluck('name')->map(fn ($n) => mb_strtolower($n))->toArray();
            $extras = collect(EcoShowcaseData::fallbackStudents())
                ->reject(fn ($s) => in_array(mb_strtolower($s->name), $existingNames, true));
            $topStudents = $activeRealStudents->concat($extras)
                ->sortByDesc('total_batteries')
                ->values()
                ->take(6);
        } else {
            $topStudents = $activeRealStudents->values()->take(6);
        }

        $fallbackFeed = $liveFeed->isEmpty() ? collect(EcoShowcaseData::fallbackLiveFeed()) : collect();

        return view('GreenPoint.home', compact(
            'user',
            'title',
            'weekKey',
            'batteries',
            'topClasses',
            'topStudents',
            'featuredRewards',
            'activeQuiz',
            'activities',
            'liveFeed',
            'fallbackFeed',
            'monthlyTrend',
            'batteryBreakdown',
            'recentTransactions',
            'weeklyQuizAttempt',
            'userClass',
            'affordableRewardsCount',
            'stats'
        ));
    }
}
