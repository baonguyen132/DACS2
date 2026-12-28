<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Battery;
use App\Models\GreenActivity;
use App\Models\PointTransaction;
use App\Models\QuizAttempt;
use App\Models\QuizWeek;
use App\Models\Reward;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\GreenPointService;
use Illuminate\Support\Facades\Auth;

class HomeControllerUser extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $title = 'GREEN POINT – Tích pin xanh, nhận đặc quyền thật';
        $weekKey = GreenPointService::currentWeekKey();

        $batteries = Battery::orderBy('point')->get();
        $topClasses = SchoolClass::orderByDesc('current_week_points')->take(5)->get();
        $featuredRewards = Reward::where('is_active', true)->orderBy('points_required')->take(4)->get();
        $activeQuiz = QuizWeek::where('week_key', $weekKey)->where('status', 'open')->first()
            ?? QuizWeek::where('status', 'open')->latest()->first();
        $activities = GreenActivity::where('status', 'active')->orderBy('activity_date')->take(3)->get();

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

        $stats = [
            'students' => User::where('status', User::ROLE_STUDENT)->count(),
            'batteries_collected' => (int) PointTransaction::where('source_type', 'battery')
                ->where('status', 'confirmed')
                ->sum('quantity'),
            'classes' => SchoolClass::count(),
            'rewards' => Reward::where('is_active', true)->count(),
        ];

        return view('GreenPoint.home', compact(
            'user',
            'title',
            'weekKey',
            'batteries',
            'topClasses',
            'featuredRewards',
            'activeQuiz',
            'activities',
            'recentTransactions',
            'weeklyQuizAttempt',
            'userClass',
            'affordableRewardsCount',
            'stats'
        ));
    }
}
