<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'topic',
        'question_type',
        'difficulty',
        'question_text',
        'image_url',
        'options',
        'correct_option',
        'explanation',
        'is_active',
    ];

    protected $casts = [
        'options' => 'array',
        'is_active' => 'boolean',
    ];

    public static function topicLabels(): array
    {
        return [
            'pin' => 'Kiến thức về pin',
            'an_toan' => 'An toàn pin',
            'thu_gom' => 'Thu gom pin',
            'moi_truong' => 'Môi trường',
            'tai_che' => 'Tái chế',
        ];
    }

    public static function typeLabels(): array
    {
        return [
            'mcq' => 'Trắc nghiệm 4 lựa chọn',
            'true_false' => 'Đúng / Sai',
            'image' => 'Chọn hình ảnh đúng',
            'situation' => 'Tình huống thực tế',
            'behavior' => 'Nhận diện hành vi',
        ];
    }

    public function topicLabel(): string
    {
        return self::topicLabels()[$this->topic] ?? $this->topic;
    }

    public function typeLabel(): string
    {
        return self::typeLabels()[$this->question_type] ?? $this->question_type;
    }

    public function difficultyLabel(): string
    {
        return match ($this->difficulty) {
            'easy' => 'Dễ',
            'medium' => 'Trung bình',
            'hard' => 'Khó',
            default => $this->difficulty,
        };
    }
}

