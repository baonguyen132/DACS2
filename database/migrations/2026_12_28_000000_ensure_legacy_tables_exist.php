<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('batterys')) {
            Schema::create('batterys', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name_battery', 100);
                $table->string('size', 100)->default('');
                $table->string('shape', 100)->default('');
                $table->double('point', 10, 2)->default(2);
                $table->string('image', 100)->default('');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blogs')) {
            Schema::create('blogs', function (Blueprint $table) {
                $table->increments('id');
                $table->string('content', 1000);
                $table->unsignedBigInteger('idUser')->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cart')) {
            Schema::create('cart', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedBigInteger('iduser')->index();
                $table->string('address', 100)->default('');
                $table->integer('total')->default(0);
                $table->string('token', 100)->nullable();
                $table->string('image', 100)->default('NULL');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('detail')) {
            Schema::create('detail', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('idcart')->index();
                $table->integer('idbatterys')->index();
                $table->integer('count')->default(1);
            });
        }

        if (!Schema::hasTable('voucher_branchs')) {
            Schema::create('voucher_branchs', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name_branch_voucher', 100);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('voucher')) {
            Schema::create('voucher', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name_voucher', 20);
                $table->string('code_voucher', 30);
                $table->integer('point')->default(0);
                $table->string('image', 100)->nullable();
                $table->integer('IDClient')->nullable()->default(0);
                $table->integer('id_branch_voucher')->index();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        // Keep legacy tables intact on rollback to prevent accidental data loss.
    }
};

