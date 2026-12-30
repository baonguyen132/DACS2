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
use App\Services\GreenPointService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeControllerUser extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $title = 'GREEN POINT – Tích pin xanh, nhận đặc quyền thật';
        $weekKey = GreenPointService::currentWeekKey();

        $batteries = Battery::orderBy('point')->get();
        $topClasses = SchoolClass::orderByDesc('current_week_points')->take(6)->get();
        $topStudents = User::where('status', User::ROLE_STUDENT)
            ->orderByDesc('total_batteries')
            ->orderByDesc('point')
            ->take(5)
            ->get();

        $featuredRewards = Reward::where('is_active', true)->orderBy('points_required')->take(4)->get();
        $activeQuiz = QuizWeek::where('week_key', $weekKey)->where('status', 'open')->first()
            ?? QuizWeek::where('status', 'open')->latest()->first();
        $activities = GreenActivity::where('status', 'active')->orderBy('activity_date')->take(3)->get();

        // Luồng hoạt động trực tiếp toàn trường (Live Feed)
        $liveFeed = PointTransaction::with('user')
            ->where('status', 'confirmed')
            ->latest('confirmed_at')
            ->take(7)
            ->get();

        // Biểu đồ tăng trưởng 5 tháng liên tiếp (Tháng 1 -> Tháng 5 của Học kỳ Xanh)
        $monthBuckets = [];
        for ($m = 4; $m >= 0; $m--) {
            $md = now()->startOfMonth()->subMonths($m);
            $monthBuckets[$md->format('Y-m')] = 'Tháng ' . $md->format('m/Y');
        }

        $start5Months = now()->startOfMonth()->subMonths(4);
        $monthlyRaw = PointTransaction::select(
            DB::raw("DATE_FORMAT(COALESCE(confirmed_at, created_at), '%Y-%m') as ym"),
            DB::raw("SUM(CASE WHEN source_type = 'battery' THEN quantity ELSE 0 END) as batteries"),
            DB::raw("SUM(CASE WHEN points > 0 THEN points ELSE 0 END) as gp")
        )
            ->where('status', 'confirmed')
            ->where('created_at', '>=', $start5Months)
            ->groupBy('ym')
            ->get()
            ->keyBy('ym');

        $monthlyTrend = [];
        foreach ($monthBuckets as $ym => $label) {
            $monthlyTrend[] = [
                'ym' => $ym,
                'label' => $label,
                'short' => 'T' . (int) substr($ym, 5, 2),
                'batteries' => (int) ($monthlyRaw[$ym]->batteries ?? 0),
                'gp' => (int) ($monthlyRaw[$ym]->gp ?? 0),
            ];
        }

        $recentTransactions = collect();
        $weeklyQuizAttempt = null;
        $userClass = null;
        $affordableRewardsCount = 0;

        if ($user) {
            $recentTransactions = PointTransaction::where('user_id', $user->id)
                ->latest()
                ->take(6)
                ->get();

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

        $totalBatteries = (int) PointTransaction::where('source_type', 'battery')
            ->where('status', 'confirmed')
            ->sum('quantity');

        $stats = [
            'students' => User::where('status', User::ROLE_STUDENT)->count(),
            'batteries_collected' => $totalBatteries,
            'classes' => SchoolClass::count(),
            'rewards' => Reward::where('is_active', true)->count(),
            'redemptions_done' => RewardRedemption::whereIn('status', ['approved', 'delivered'])->count(),
            'quiz_turns' => QuizAttempt::where('status', 'submitted')->count(),
            'weeks_active' => max(22, QuizWeek::count()),
            'months_active' => 5,
            'handover_batches' => 3,
            'soil_saved_m3' => $totalBatteries,
        ];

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
            'monthlyTrend',
            'recentTransactions',
            'weeklyQuizAttempt',
            'userClass',
            'affordableRewardsCount',
            'stats'
        ));
    }
}
