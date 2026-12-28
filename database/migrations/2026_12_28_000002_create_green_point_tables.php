<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('school_classes')) {
            Schema::create('school_classes', function (Blueprint $table) {
                $table->id();
                $table->string('name', 32)->unique();
                $table->string('grade', 16)->default('10');
                $table->unsignedBigInteger('homeroom_teacher_id')->nullable();
                $table->integer('current_week_points')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('point_transactions')) {
            Schema::create('point_transactions', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('class_name', 32)->nullable()->index();
                $table->enum('source_type', ['battery', 'quiz', 'activity', 'reward', 'adjustment'])->index();
                $table->integer('points');
                $table->string('battery_type', 100)->nullable();
                $table->integer('quantity')->default(0);
                $table->integer('class_points_awarded')->default(0);
                $table->string('week_key', 16)->index();
                $table->string('description', 500)->nullable();
                $table->enum('status', ['pending', 'confirmed', 'rejected', 'cancelled'])->default('pending')->index();
                $table->unsignedBigInteger('confirmed_by')->nullable();
                $table->timestamp('confirmed_at')->nullable();
                $table->json('meta')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('class_point_transactions')) {
            Schema::create('class_point_transactions', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->unsignedBigInteger('school_class_id')->index();
                $table->string('class_name', 32)->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('point_transaction_id')->nullable()->index();
                $table->enum('source_type', ['battery', 'event', 'propaganda', 'weekly_challenge', 'adjustment'])->index();
                $table->integer('points');
                $table->string('week_key', 16)->index();
                $table->string('description', 500)->nullable();
                $table->enum('status', ['pending', 'confirmed', 'rejected', 'revoked'])->default('confirmed')->index();
                $table->unsignedBigInteger('confirmed_by')->nullable();
                $table->timestamp('confirmed_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('weekly_class_summaries')) {
            Schema::create('weekly_class_summaries', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('school_class_id')->index();
                $table->string('class_name', 32);
                $table->string('week_key', 16)->index();
                $table->integer('total_points')->default(0);
                $table->decimal('emulation_score', 3, 1)->default(0);
                $table->enum('status', ['open', 'locked', 'approved'])->default('locked');
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();
                $table->unique(['school_class_id', 'week_key']);
            });
        }

        if (!Schema::hasTable('quiz_questions')) {
            Schema::create('quiz_questions', function (Blueprint $table) {
                $table->id();
                $table->enum('topic', ['pin', 'an_toan', 'thu_gom', 'moi_truong', 'tai_che'])->index();
                $table->enum('question_type', ['mcq', 'true_false', 'image', 'situation', 'behavior'])->default('mcq');
                $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('easy');
                $table->text('question_text');
                $table->string('image_url', 255)->nullable();
                $table->json('options');
                $table->string('correct_option', 8);
                $table->text('explanation')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('quiz_weeks')) {
            Schema::create('quiz_weeks', function (Blueprint $table) {
                $table->id();
                $table->string('week_key', 16)->unique();
                $table->string('title', 200);
                $table->text('description')->nullable();
                $table->integer('question_count')->default(10);
                $table->integer('duration_minutes')->default(6);
                $table->integer('points_per_question')->default(2);
                $table->json('question_ids')->nullable();
                $table->timestamp('opens_at')->nullable();
                $table->timestamp('closes_at')->nullable();
                $table->enum('status', ['draft', 'open', 'locked'])->default('open');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('quiz_attempts')) {
            Schema::create('quiz_attempts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('quiz_week_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->json('question_order')->nullable();
                $table->json('option_orders')->nullable();
                $table->json('answers')->nullable();
                $table->integer('correct_count')->default(0);
                $table->integer('total_questions')->default(10);
                $table->integer('score')->default(0);
                $table->enum('status', ['in_progress', 'submitted', 'invalidated'])->default('in_progress');
                $table->boolean('is_retake_granted')->default(false);
                $table->unsignedBigInteger('granted_by')->nullable();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('rewards')) {
            Schema::create('rewards', function (Blueprint $table) {
                $table->id();
                $table->string('name', 200);
                $table->text('description')->nullable();
                $table->integer('points_required');
                $table->integer('quantity')->default(0);
                $table->integer('remaining')->default(0);
                $table->string('condition_text', 255)->nullable();
                $table->string('manager_name', 150)->nullable();
                $table->date('valid_until')->nullable();
                $table->string('icon', 64)->default('bx-gift');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('reward_redemptions')) {
            Schema::create('reward_redemptions', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->unsignedBigInteger('user_id')->index();
                $table->unsignedBigInteger('reward_id')->index();
                $table->integer('points_cost');
                $table->enum('status', ['pending', 'approved', 'delivered', 'rejected', 'cancelled'])->default('pending')->index();
                $table->string('note', 500)->nullable();
                $table->string('admin_note', 500)->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->unsignedBigInteger('delivered_by')->nullable();
                $table->timestamp('delivered_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('green_activities')) {
            Schema::create('green_activities', function (Blueprint $table) {
                $table->id();
                $table->string('title', 200);
                $table->enum('scope', ['individual', 'class'])->default('individual');
                $table->integer('points')->default(0);
                $table->integer('class_points')->default(0);
                $table->date('activity_date')->nullable();
                $table->text('description')->nullable();
                $table->enum('status', ['active', 'closed'])->default('active');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('actor_id')->nullable()->index();
                $table->string('actor_name', 150)->nullable();
                $table->string('action', 100)->index();
                $table->string('target_type', 100)->nullable();
                $table->unsignedBigInteger('target_id')->nullable();
                $table->json('before_state')->nullable();
                $table->json('after_state')->nullable();
                $table->string('ip_address', 64)->nullable();
                $table->string('note', 500)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        foreach ([
            'audit_logs',
            'green_activities',
            'reward_redemptions',
            'rewards',
            'quiz_attempts',
            'quiz_weeks',
            'quiz_questions',
            'weekly_class_summaries',
            'class_point_transactions',
            'point_transactions',
            'school_classes',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};

