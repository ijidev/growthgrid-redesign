<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSignalFeatureTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('signals', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('price')->nullable();
            $table->string('percentage')->nullable();
            $table->string('status')->default('inactive');
            $table->timestamps();
        });

        Schema::create('user_signals', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('user_id')->nullable();
            $table->bigInteger('signal_id')->nullable();
            $table->string('status')->default('off');
            $table->boolean('purchased')->default(false);
            $table->timestamps();
        });

        Schema::create('user_plan_requirements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('user_id')->nullable();
            $table->bigInteger('plan_id')->nullable();
            $table->string('status')->default('off');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('withdrawal_password')->nullable()->after('withdrawotp');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_plan_requirements');
        Schema::dropIfExists('user_signals');
        Schema::dropIfExists('signals');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('withdrawal_password');
        });
    }
}
