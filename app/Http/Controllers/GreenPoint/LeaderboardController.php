<?php

namespace App\Http\Controllers\GreenPoint;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\User;
use App\Models\WeeklyClassSummary;
use App\Services\GreenPointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $title = 'Bảng xếp hạng – GREEN POINT';
        $tab = $request->get('tab', 'class');
        $weekKey = GreenPointService::currentWeekKey();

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
        $weekSummaries = collect();
        if ($selectedWeek) {
            $weekSummaries = WeeklyClassSummary::where('week_key', $selectedWeek)
                ->orderByDesc('total_points')
                ->get();
        }

        return view('GreenPoint.leaderboard', compact(
            'user',
            'title',
            'tab',
            'weekKey',
            'classes',
            'students',
            'recentWeeks',
            'selectedWeek',
            'weekSummaries'
        ));
    }
}

