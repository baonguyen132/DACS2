<?php

namespace App\Http\Controllers\GreenPoint;

use App\Http\Controllers\Controller;
use App\Models\Battery;
use App\Models\PointTransaction;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Auth;

class CollectionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $title = 'Thu gom pin – GREEN POINT';
        $batteries = Battery::orderBy('point')->get();

        $transactions = collect();
        $userClass = null;
        $summary = ['confirmed_count' => 0, 'pending_count' => 0, 'total_qty' => 0, 'total_gp' => 0];

        if ($user) {
            $transactions = PointTransaction::with('confirmer')
                ->where('user_id', $user->id)
                ->where('source_type', 'battery')
                ->latest()
                ->paginate(15);

            $userClass = $user->class_name ? SchoolClass::where('name', $user->class_name)->first() : null;

            $summary = [
                'confirmed_count' => PointTransaction::where('user_id', $user->id)->where('source_type', 'battery')->where('status', 'confirmed')->count(),
                'pending_count' => PointTransaction::where('user_id', $user->id)->where('source_type', 'battery')->where('status', 'pending')->count(),
                'total_qty' => (int) PointTransaction::where('user_id', $user->id)->where('source_type', 'battery')->where('status', 'confirmed')->sum('quantity'),
                'total_gp' => (int) PointTransaction::where('user_id', $user->id)->where('source_type', 'battery')->where('status', 'confirmed')->sum('points'),
            ];
        }

        return view('GreenPoint.collection', compact('user', 'title', 'batteries', 'transactions', 'userClass', 'summary'));
    }
}

