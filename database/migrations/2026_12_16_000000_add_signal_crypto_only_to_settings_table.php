<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSignalCryptoOnlyToSettingsTable extends Migration
{
    /**
     * Signal purchases are crypto-deposit only by default. Existing installs
     * get the column from the automatic schema repair (remedy.sql) after a
     * deploy; this migration keeps fresh installs and artisan migrate in sync.
     */
    public function up()
    {
        if (!Schema::hasColumn('settings', 'signal_crypto_only')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->string('signal_crypto_only')->default('on');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('settings', 'signal_crypto_only')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('signal_crypto_only');
            });
        }
    }
}
