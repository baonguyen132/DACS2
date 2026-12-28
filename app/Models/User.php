<?php

namespace App\Models;

use App\Http\Requests\Admin\AddEmployee;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Vai trò người dùng theo đặc tả GREEN POINT
    const ROLE_UNCONFIRMED_STAFF = 0;
    const ROLE_STAFF = 1;            // Nhân viên điểm thu gom
    const ROLE_ADMIN = 2;            // Quản trị viên / Đoàn trường
    const ROLE_TEACHER = 3;          // Giáo viên chủ nhiệm (GVCN)
    const ROLE_SUPER_ADMIN = 4;      // Quản trị viên cấp cao
    const ROLE_STUDENT = 5;          // Học sinh
    const ROLE_UNCONFIRMED_USER = 50;

    protected $fillable = [
        'name',
        'student_code',
        'class_name',
        'email',
        'password',
        'cccd',
        'dob',
        'token',
        'pob',
        'gender',
        'address',
        'status',
        'point',
        'battery_points',
        'quiz_points',
        'activity_points',
        'spent_points',
        'total_batteries',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function isAdmin(): bool
    {
        return in_array((int) $this->status, [self::ROLE_ADMIN, self::ROLE_SUPER_ADMIN], true);
    }

    public function isTeacher(): bool
    {
        return (int) $this->status === self::ROLE_TEACHER;
    }

    public function isStaff(): bool
    {
        return (int) $this->status === self::ROLE_STAFF;
    }

    public function isStudent(): bool
    {
        return (int) $this->status === self::ROLE_STUDENT;
    }

    public function canAccessPortal(): bool
    {
        return in_array((int) $this->status, [
            self::ROLE_STAFF,
            self::ROLE_ADMIN,
            self::ROLE_TEACHER,
            self::ROLE_SUPER_ADMIN,
        ], true);
    }

    public function roleLabel(): string
    {
        return match ((int) $this->status) {
            self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN => 'Đoàn trường / Quản trị',
            self::ROLE_TEACHER => 'Giáo viên chủ nhiệm',
            self::ROLE_STAFF => 'Nhân viên thu gom',
            self::ROLE_STUDENT => 'Học sinh',
            default => 'Chờ xác nhận',
        };
    }

    public function pointTransactions()
    {
        return $this->hasMany(PointTransaction::class, 'user_id')->latest();
    }

    public function rewardRedemptions()
    {
        return $this->hasMany(RewardRedemption::class, 'user_id')->latest();
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class, 'user_id')->latest();
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_name', 'name');
    }

    public static function createPassword(AddEmployee $request)
    {
        $digit = $request->CCCD[9] . $request->CCCD[10] . $request->CCCD[11];

        $array = explode('@', $request->gmail);
        $password = ucfirst(trim($array[0])) . '/admin@' . $digit;

        return $password;
    }
}
