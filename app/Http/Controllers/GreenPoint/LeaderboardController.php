<?php

namespace App\Http\Controllers\GreenPoint;

use App\Http\Controllers\Controller;
use App\Models\PointTransaction;
use App\Models\QuizAttempt;
use App\Models\RewardRedemption;
use App\Models\SchoolClass;
use App\Models\User;
use App\Models\WeeklyClassSummary;
use App\Services\EcoShowcaseData;
use App\Services\GreenPointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $title = 'Bảng xếp hạng – Hệ sinh thái GREEN POINT';
        $tab = $request->get('tab', 'class');
        $weekKey = GreenPointService::currentWeekKey();

        $classes = collect();
        $students = collect();
        $recentWeeks = collect();
        $weekSummaries = collect();
        $selectedWeek = null;
        $dbCounts = [];

        try {
            $classes = SchoolClass::with('teacher')
                ->orderByDesc('current_week_points')
                ->orderBy('name')
                ->get();

            $students = User::where('status', User::ROLE_STUDENT)
                ->orderByDesc('total_batteries')
                ->orderByDesc('point')
                ->take(20)
                ->get();

            $recentWeeks = WeeklyClassSummary::select('week_key')
                ->distinct()
                ->orderByDesc('week_key')
                ->take(22)
                ->pluck('week_key');

            $selectedWeek = $request->get('week', $recentWeeks->first());
            if ($selectedWeek) {
                $weekSummaries = WeeklyClassSummary::where('week_key', $selectedWeek)
                    ->orderByDesc('total_points')
                    ->get();
            }

            $dbCounts = [
                'students' => User::where('status', User::ROLE_STUDENT)->count(),
                'batteries' => (int) PointTransaction::where('source_type', 'battery')->where('status', 'confirmed')->sum('quantity'),
                'classes' => SchoolClass::count(),
                'qualified_classes' => SchoolClass::where('current_week_points', '>=', 50)->count(),
                'redemptions' => RewardRedemption::whereIn('status', ['approved', 'delivered'])->count(),
                'quiz_turns' => QuizAttempt::where('status', 'submitted')->count(),
            ];
        } catch (Throwable $e) {
        }

        if ($classes->isEmpty()) {
            $classes = collect(EcoShowcaseData::fallbackClasses());
        }
        if ($students->isEmpty()) {
            $students = collect(EcoShowcaseData::fallbackStudents());
        }
        $stats = EcoShowcaseData::schoolStats($dbCounts);

        return view('GreenPoint.leaderboard', compact(
            'user',
            'title',
            'tab',
            'weekKey',
            'classes',
            'students',
            'recentWeeks',
            'selectedWeek',
            'weekSummaries',
            'stats'
        ));
    }
}
