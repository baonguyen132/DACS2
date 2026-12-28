<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Battery;
use App\Models\ClassPointTransaction;
use App\Models\PointTransaction;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Models\SchoolClass;
use App\Models\User;
use App\Models\WeeklyClassSummary;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class GreenPointService
{
    public static function currentWeekKey(): string
    {
        return now()->format('o-\WW');
    }

    public static function generateCode(string $prefix): string
    {
        return $prefix . '-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
    }

    public static function log(
        ?User $actor,
        string $action,
        ?string $targetType = null,
        ?int $targetId = null,
        ?array $before = null,
        ?array $after = null,
        ?string $note = null
    ): void {
        AuditLog::create([
            'actor_id' => $actor?->id,
            'actor_name' => $actor?->name ?? 'Hệ thống',
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'before_state' => $before,
            'after_state' => $after,
            'ip_address' => request()?->ip(),
            'note' => $note,
        ]);
    }

    /**
     * Ghi nhận thu gom pin và cộng đồng thời vào Green Point cá nhân + Green Class tập thể lớp.
     */
    public function recordBatteryCollection(
        User $student,
        Battery $battery,
        int $quantity,
        User $staff,
        bool $confirmImmediately = true,
        ?string $note = null
    ): PointTransaction {
        if ($quantity <= 0) {
            throw new RuntimeException('Số lượng pin phải lớn hơn 0.');
        }

        return DB::transaction(function () use ($student, $battery, $quantity, $staff, $confirmImmediately, $note) {
            $pointsPerUnit = (int) round($battery->point);
            $totalPoints = $pointsPerUnit * $quantity;
            $weekKey = self::currentWeekKey();
            $code = self::generateCode('PIN');

            $tx = PointTransaction::create([
                'code' => $code,
                'user_id' => $student->id,
                'class_name' => $student->class_name,
                'source_type' => 'battery',
                'points' => $totalPoints,
                'battery_type' => $battery->name_battery,
                'quantity' => $quantity,
                'class_points_awarded' => $confirmImmediately ? $totalPoints : 0,
                'week_key' => $weekKey,
                'description' => $note ?: "Thu gom {$quantity} {$battery->name_battery}",
                'status' => $confirmImmediately ? 'confirmed' : 'pending',
                'confirmed_by' => $confirmImmediately ? $staff->id : null,
                'confirmed_at' => $confirmImmediately ? now() : null,
                'meta' => [
                    'battery_id' => $battery->id,
                    'points_per_unit' => $pointsPerUnit,
                ],
            ]);

            if ($confirmImmediately) {
                $this->applyConfirmedBattery($tx, $student, $totalPoints, $quantity, $staff, $weekKey);
            }

            self::log(
                $staff,
                $confirmImmediately ? 'battery_collection_confirmed' : 'battery_collection_created',
                PointTransaction::class,
                $tx->id,
                null,
                $tx->toArray(),
                "Ghi nhận {$quantity} {$battery->name_battery} cho {$student->name}"
            );

            return $tx;
        });
    }

    public function confirmBatteryTransaction(PointTransaction $tx, User $staff): PointTransaction
    {
        if ($tx->status !== 'pending') {
            throw new RuntimeException('Giao dịch này không ở trạng thái chờ xác nhận.');
        }

        return DB::transaction(function () use ($tx, $staff) {
            $before = $tx->toArray();
            $student = User::lockForUpdate()->findOrFail($tx->user_id);

            $tx->update([
                'status' => 'confirmed',
                'class_points_awarded' => $tx->points,
                'confirmed_by' => $staff->id,
                'confirmed_at' => now(),
            ]);

            $this->applyConfirmedBattery($tx, $student, $tx->points, $tx->quantity, $staff, $tx->week_key);

            self::log(
                $staff,
                'battery_collection_confirmed',
                PointTransaction::class,
                $tx->id,
                $before,
                $tx->fresh()->toArray(),
                "Xác nhận giao dịch {$tx->code}"
            );

            return $tx;
        });
    }

    protected function applyConfirmedBattery(
        PointTransaction $tx,
        User $student,
        int $totalPoints,
        int $quantity,
        User $staff,
        string $weekKey
    ): void {
        $student->increment('point', $totalPoints);
        $student->increment('battery_points', $totalPoints);
        $student->increment('total_batteries', $quantity);

        if ($student->class_name) {
            $schoolClass = SchoolClass::firstOrCreate(
                ['name' => $student->class_name],
                ['grade' => preg_replace('/\D.*/', '', $student->class_name) ?: '10']
            );

            ClassPointTransaction::create([
                'code' => self::generateCode('CLS'),
                'school_class_id' => $schoolClass->id,
                'class_name' => $schoolClass->name,
                'user_id' => $student->id,
                'point_transaction_id' => $tx->id,
                'source_type' => 'battery',
                'points' => $totalPoints,
                'week_key' => $weekKey,
                'description' => "Học sinh {$student->name} đóng góp {$quantity} {$tx->battery_type} ({$tx->code})",
                'status' => 'confirmed',
                'confirmed_by' => $staff->id,
                'confirmed_at' => now(),
            ]);

            if ($weekKey === self::currentWeekKey()) {
                $schoolClass->increment('current_week_points', $totalPoints);
            }
        }
    }

    public function rejectBatteryTransaction(PointTransaction $tx, User $staff, string $reason): PointTransaction
    {
        if ($tx->status !== 'pending') {
            throw new RuntimeException('Chỉ có thể từ chối giao dịch đang chờ xác nhận.');
        }

        $before = $tx->toArray();
        $tx->update([
            'status' => 'rejected',
            'confirmed_by' => $staff->id,
            'confirmed_at' => now(),
            'description' => trim(($tx->description ? $tx->description . ' | ' : '') . 'Lý do từ chối: ' . $reason),
        ]);

        self::log($staff, 'battery_collection_rejected', PointTransaction::class, $tx->id, $before, $tx->fresh()->toArray(), $reason);

        return $tx;
    }

    /**
     * Thu hồi giao dịch đã xác nhận (khi sai số lượng / gian lận) ở CẢ hai hệ thống điểm.
     */
    public function revokeConfirmedTransaction(PointTransaction $tx, User $admin, string $reason): PointTransaction
    {
        if ($tx->status !== 'confirmed') {
            throw new RuntimeException('Chỉ có thể thu hồi giao dịch đã xác nhận.');
        }

        return DB::transaction(function () use ($tx, $admin, $reason) {
            $before = $tx->toArray();
            $student = User::lockForUpdate()->findOrFail($tx->user_id);

            $student->point = max(0, $student->point - $tx->points);
            if ($tx->source_type === 'battery') {
                $student->battery_points = max(0, $student->battery_points - $tx->points);
                $student->total_batteries = max(0, $student->total_batteries - $tx->quantity);
            } elseif ($tx->source_type === 'quiz') {
                $student->quiz_points = max(0, $student->quiz_points - $tx->points);
            } elseif ($tx->source_type === 'activity') {
                $student->activity_points = max(0, $student->activity_points - $tx->points);
            }
            $student->save();

            $tx->update([
                'status' => 'cancelled',
                'description' => trim(($tx->description ? $tx->description . ' | ' : '') . 'Đã thu hồi: ' . $reason),
            ]);

            $classTxs = ClassPointTransaction::where('point_transaction_id', $tx->id)
                ->where('status', 'confirmed')
                ->get();

            foreach ($classTxs as $classTx) {
                $classTx->update(['status' => 'revoked']);
                $schoolClass = SchoolClass::find($classTx->school_class_id);
                if ($schoolClass && $classTx->week_key === self::currentWeekKey()) {
                    $schoolClass->current_week_points = max(0, $schoolClass->current_week_points - $classTx->points);
                    $schoolClass->save();
                }
            }

            self::log($admin, 'transaction_revoked', PointTransaction::class, $tx->id, $before, $tx->fresh()->toArray(), $reason);

            return $tx;
        });
    }

    /**
     * Cộng điểm GREEN QUIZ (chỉ cộng vào GP cá nhân, KHÔNG cộng vào Green Class).
     */
    public function awardQuizPoints(User $student, int $score, int $correctCount, int $totalQuestions, string $weekTitle, int $attemptId): ?PointTransaction
    {
        if ($score <= 0) {
            return null;
        }

        return DB::transaction(function () use ($student, $score, $correctCount, $totalQuestions, $weekTitle, $attemptId) {
            $tx = PointTransaction::create([
                'code' => self::generateCode('QIZ'),
                'user_id' => $student->id,
                'class_name' => $student->class_name,
                'source_type' => 'quiz',
                'points' => $score,
                'class_points_awarded' => 0,
                'week_key' => self::currentWeekKey(),
                'description' => "GREEN QUIZ: {$weekTitle} ({$correctCount}/{$totalQuestions} câu đúng)",
                'status' => 'confirmed',
                'confirmed_at' => now(),
                'meta' => ['attempt_id' => $attemptId],
            ]);

            $student->increment('point', $score);
            $student->increment('quiz_points', $score);

            return $tx;
        });
    }

    /**
     * Gửi yêu cầu đổi thưởng (KHÔNG trừ điểm khi mới gửi yêu cầu).
     */
    public function requestReward(User $student, Reward $reward, ?string $note = null): RewardRedemption
    {
        if (!$reward->isAvailable()) {
            throw new RuntimeException('Phần thưởng này hiện đã hết hoặc tạm khóa.');
        }

        if ($student->point < $reward->points_required) {
            throw new RuntimeException('Bạn chưa đủ điểm Green Point để đổi đặc quyền này.');
        }

        $pendingSame = RewardRedemption::where('user_id', $student->id)
            ->where('reward_id', $reward->id)
            ->where('status', 'pending')
            ->exists();
        if ($pendingSame) {
            throw new RuntimeException('Bạn đã có một yêu cầu đổi đặc quyền này đang chờ duyệt.');
        }

        $redemption = RewardRedemption::create([
            'code' => self::generateCode('RWD'),
            'user_id' => $student->id,
            'reward_id' => $reward->id,
            'points_cost' => $reward->points_required,
            'status' => 'pending',
            'note' => $note,
        ]);

        self::log($student, 'reward_requested', RewardRedemption::class, $redemption->id, null, $redemption->toArray());

        return $redemption;
    }

    /**
     * Duyệt yêu cầu đổi thưởng — CHỈ TRỪ ĐIỂM KHI YÊU CẦU ĐƯỢC DUYỆT.
     */
    public function approveRedemption(RewardRedemption $redemption, User $admin, ?string $adminNote = null): RewardRedemption
    {
        if ($redemption->status !== 'pending') {
            throw new RuntimeException('Yêu cầu này không ở trạng thái chờ duyệt.');
        }

        return DB::transaction(function () use ($redemption, $admin, $adminNote) {
            $before = $redemption->toArray();
            $student = User::lockForUpdate()->findOrFail($redemption->user_id);
            $reward = Reward::lockForUpdate()->findOrFail($redemption->reward_id);

            if ($reward->remaining <= 0) {
                throw new RuntimeException('Phần thưởng đã hết số lượng.');
            }
            if ($student->point < $redemption->points_cost) {
                throw new RuntimeException('Học sinh không còn đủ điểm Green Point để duyệt yêu cầu này.');
            }

            $student->decrement('point', $redemption->points_cost);
            $student->increment('spent_points', $redemption->points_cost);
            $reward->decrement('remaining');

            $redemption->update([
                'status' => 'approved',
                'admin_note' => $adminNote,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            PointTransaction::create([
                'code' => self::generateCode('EXC'),
                'user_id' => $student->id,
                'class_name' => $student->class_name,
                'source_type' => 'reward',
                'points' => -$redemption->points_cost,
                'week_key' => self::currentWeekKey(),
                'description' => "Đổi đặc quyền: {$reward->name} ({$redemption->code})",
                'status' => 'confirmed',
                'confirmed_by' => $admin->id,
                'confirmed_at' => now(),
                'meta' => ['redemption_id' => $redemption->id],
            ]);

            self::log($admin, 'reward_approved', RewardRedemption::class, $redemption->id, $before, $redemption->fresh()->toArray(), $adminNote);

            return $redemption;
        });
    }

    public function deliverRedemption(RewardRedemption $redemption, User $admin, ?string $adminNote = null): RewardRedemption
    {
        if ($redemption->status !== 'approved') {
            throw new RuntimeException('Chỉ xác nhận trao thưởng cho yêu cầu đã được duyệt.');
        }

        $before = $redemption->toArray();
        $redemption->update([
            'status' => 'delivered',
            'admin_note' => $adminNote ?: $redemption->admin_note,
            'delivered_by' => $admin->id,
            'delivered_at' => now(),
        ]);

        self::log($admin, 'reward_delivered', RewardRedemption::class, $redemption->id, $before, $redemption->fresh()->toArray(), $adminNote);

        return $redemption;
    }

    public function rejectOrCancelRedemption(RewardRedemption $redemption, User $actor, string $status, ?string $note = null): RewardRedemption
    {
        if (!in_array($status, ['rejected', 'cancelled'], true)) {
            throw new RuntimeException('Trạng thái không hợp lệ.');
        }
        if ($redemption->status !== 'pending') {
            throw new RuntimeException('Chỉ có thể từ chối hoặc hủy yêu cầu đang chờ duyệt.');
        }

        $before = $redemption->toArray();
        $redemption->update([
            'status' => $status,
            'admin_note' => $note,
            'reviewed_by' => $actor->id,
            'reviewed_at' => now(),
        ]);

        self::log($actor, "reward_{$status}", RewardRedemption::class, $redemption->id, $before, $redemption->fresh()->toArray(), $note);

        return $redemption;
    }

    public function awardIndividualActivity(User $student, int $points, string $title, User $admin): PointTransaction
    {
        return DB::transaction(function () use ($student, $points, $title, $admin) {
            $tx = PointTransaction::create([
                'code' => self::generateCode('ACT'),
                'user_id' => $student->id,
                'class_name' => $student->class_name,
                'source_type' => 'activity',
                'points' => $points,
                'week_key' => self::currentWeekKey(),
                'description' => "Hoạt động môi trường: {$title}",
                'status' => 'confirmed',
                'confirmed_by' => $admin->id,
                'confirmed_at' => now(),
            ]);

            $student->increment('point', $points);
            $student->increment('activity_points', $points);

            self::log($admin, 'activity_points_awarded', PointTransaction::class, $tx->id, null, $tx->toArray(), $title);

            return $tx;
        });
    }

    public function awardClassPoints(SchoolClass $schoolClass, int $points, string $sourceType, string $description, User $actor): ClassPointTransaction
    {
        return DB::transaction(function () use ($schoolClass, $points, $sourceType, $description, $actor) {
            $weekKey = self::currentWeekKey();
            $tx = ClassPointTransaction::create([
                'code' => self::generateCode('CLS'),
                'school_class_id' => $schoolClass->id,
                'class_name' => $schoolClass->name,
                'source_type' => $sourceType,
                'points' => $points,
                'week_key' => $weekKey,
                'description' => $description,
                'status' => 'confirmed',
                'confirmed_by' => $actor->id,
                'confirmed_at' => now(),
            ]);

            $schoolClass->increment('current_week_points', $points);

            self::log($actor, 'class_points_awarded', ClassPointTransaction::class, $tx->id, null, $tx->toArray(), $description);

            return $tx;
        });
    }

    /**
     * Khóa sổ tuần thi đua Green Class, lưu lịch sử và reset điểm tuần mới về 0.
     */
    public function lockWeekAndSummarize(string $weekKey, User $admin): array
    {
        return DB::transaction(function () use ($weekKey, $admin) {
            $classes = SchoolClass::all();
            $summaries = [];

            foreach ($classes as $schoolClass) {
                $total = (int) ClassPointTransaction::where('school_class_id', $schoolClass->id)
                    ->where('week_key', $weekKey)
                    ->where('status', 'confirmed')
                    ->sum('points');

                $emulationScore = SchoolClass::emulationScoreFor($total);

                $summary = WeeklyClassSummary::updateOrCreate(
                    [
                        'school_class_id' => $schoolClass->id,
                        'week_key' => $weekKey,
                    ],
                    [
                        'class_name' => $schoolClass->name,
                        'total_points' => $total,
                        'emulation_score' => $emulationScore,
                        'status' => 'locked',
                    ]
                );

                if ($weekKey === self::currentWeekKey()) {
                    $schoolClass->update(['current_week_points' => 0]);
                }

                $summaries[] = $summary;
            }

            self::log($admin, 'week_locked', WeeklyClassSummary::class, null, null, ['week_key' => $weekKey, 'count' => count($summaries)]);

            return $summaries;
        });
    }
}

