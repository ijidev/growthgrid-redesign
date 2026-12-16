<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEnableTransactionPinToSettingsTable extends Migration
{
    /**
     * The transaction PIN is off by default so existing withdrawals keep
     * working after a deploy. Admins can turn it on in Website Preferences;
     * existing installs get the column from the automatic schema repair.
     */
    public function up()
    {
        if (!Schema::hasColumn('settings', 'enable_transaction_pin')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->string('enable_transaction_pin', 10)->default('no');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('settings', 'enable_transaction_pin')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('enable_transaction_pin');
            });
        }
    }
}
