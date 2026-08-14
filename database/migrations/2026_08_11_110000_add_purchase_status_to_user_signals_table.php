<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPurchaseStatusToUserSignalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_signals', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('purchased');
            $table->string('proof')->nullable()->after('payment_method');
            $table->string('purchase_status')->default('none')->after('proof');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_signals', function (Blueprint $table) {
            $table->dropColumn('purchase_status');
            $table->dropColumn('proof');
            $table->dropColumn('payment_method');
        });
    }
}