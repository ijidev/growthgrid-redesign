<?php

namespace App\Providers;

use League\Flysystem\Filesystem;
use League\Flysystem\Sftp\SftpAdapter;
use Illuminate\Support\Facades\View;
use App\Models\Settings;
use App\Models\SettingsCont;
use App\Models\TermsPrivacy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage as FacadesStorage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use App\Support\SchemaRepair;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->repairDatabaseSchemaOnce();

        FacadesStorage::extend('sftp', function ($app, $config) {
            return new Filesystem(new SftpAdapter($config));
        });

        Paginator::useBootstrap();

        // Sharing settings with all view
        $settings = Settings::where('id', '1')->first();
        $terms =  TermsPrivacy::find(1);
        $moreset =  SettingsCont::find(1);

        View::share('settings', $settings);
        View::share('terms', $terms);
        View::share('moresettings', $moreset);
        View::share('mod', $settings->modules);
    }

    /**
     * Apply the additive schema repair automatically after a deploy.
     *
     * remedy.sql is the schema source of truth: pulling new code that adds a
     * table or column should not require a manual artisan migrate on the
     * server. The repair is safe to run on every new schema: it only creates
     * missing tables and adds missing columns, never drops or rewrites data.
     *
     * A fingerprint of remedy.sql + the database name is kept in
     * storage/framework/cache so the repair runs once per schema change
     * instead of on every request.
     */
    protected function repairDatabaseSchemaOnce(): void
    {
        // Console runs (migrate, installers, queue workers) manage their own
        // schema; only repair when serving web requests after a deploy.
        if (app()->runningInConsole()) {
            return;
        }

        try {
            $sqlPath = base_path('remedy.sql');
            if (!is_file($sqlPath)) {
                return;
            }

            $connection = DB::connection();
            $fingerprint = md5_file($sqlPath) . '|' . $connection->getDriverName() . '|' . $connection->getDatabaseName();

            $dir = storage_path('framework/cache');
            $marker = $dir . '/schema-repair.fingerprint';

            if (is_file($marker) && trim((string) @file_get_contents($marker)) === $fingerprint) {
                return;
            }

            $result = SchemaRepair::repair();

            if (empty($result['errors'])) {
                if (!is_dir($dir)) {
                    @mkdir($dir, 0775, true);
                }
                @file_put_contents($marker, $fingerprint);
            } else {
                Log::warning('Schema repair finished with errors; will retry on the next request.', $result['errors']);
            }
        } catch (Throwable $e) {
            // Never break the site because the repair could not run.
            Log::error('Automatic schema repair failed: ' . $e->getMessage());
        }
    }
}