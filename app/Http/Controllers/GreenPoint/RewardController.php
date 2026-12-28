<?php

namespace App\Http\Controllers\GreenPoint;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Services\GreenPointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class RewardController extends Controller
{
    public function __construct(protected GreenPointService $service)
    {
    }

    public function index()
    {
        $user = Auth::user();
        $title = 'GREEN REWARDS – Đặc quyền xanh';

        $rewards = Reward::where('is_active', true)->orderBy('points_required')->get();
        $myRedemptions = collect();

        if ($user) {
            $myRedemptions = RewardRedemption::with('reward')
                ->where('user_id', $user->id)
                ->latest()
                ->paginate(10);
        }

        return view('GreenPoint.rewards', compact('user', 'title', 'rewards', 'myRedemptions'));
    }

    public function requestReward(Request $request, Reward $reward)
    {
        $request->validate([
            'note' => 'nullable|string|max:400',
        ]);

        try {
            $redemption = $this->service->requestReward(Auth::user(), $reward, $request->input('note'));
            return redirect()->route('rewards.index')
                ->with('success', "Đã gửi yêu cầu đổi \"{$reward->name}\" (mã {$redemption->code}). Điểm chỉ bị trừ khi Đoàn trường phê duyệt.");
        } catch (RuntimeException $e) {
            return redirect()->route('rewards.index')->with('error', $e->getMessage());
        }
    }

    public function cancel(RewardRedemption $redemption)
    {
        $user = Auth::user();
        if ($redemption->user_id !== $user->id) {
            abort(403);
        }

        try {
            $this->service->rejectOrCancelRedemption($redemption, $user, 'cancelled', 'Học sinh tự hủy yêu cầu trước khi duyệt');
            return redirect()->route('rewards.index')
                ->with('success', "Đã hủy yêu cầu {$redemption->code}. Điểm Green Point của bạn không bị trừ.");
        } catch (RuntimeException $e) {
            return redirect()->route('rewards.index')->with('error', $e->getMessage());
        }
    }
}

