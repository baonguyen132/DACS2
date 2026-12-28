<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'status')) {
                $table->tinyInteger('status')->default(5)->after('password');
            }
            if (!Schema::hasColumn('users', 'point')) {
                $table->integer('point')->default(0)->after('status');
            }
            if (!Schema::hasColumn('users', 'student_code')) {
                $table->string('student_code', 32)->nullable()->unique()->after('name');
            }
            if (!Schema::hasColumn('users', 'class_name')) {
                $table->string('class_name', 32)->nullable()->index()->after('student_code');
            }
            if (!Schema::hasColumn('users', 'battery_points')) {
                $table->integer('battery_points')->default(0)->after('point');
            }
            if (!Schema::hasColumn('users', 'quiz_points')) {
                $table->integer('quiz_points')->default(0)->after('battery_points');
            }
            if (!Schema::hasColumn('users', 'activity_points')) {
                $table->integer('activity_points')->default(0)->after('quiz_points');
            }
            if (!Schema::hasColumn('users', 'spent_points')) {
                $table->integer('spent_points')->default(0)->after('activity_points');
            }
            if (!Schema::hasColumn('users', 'total_batteries')) {
                $table->integer('total_batteries')->default(0)->after('spent_points');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['student_code', 'class_name', 'battery_points', 'quiz_points', 'activity_points', 'spent_points', 'total_batteries'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

