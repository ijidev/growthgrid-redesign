<?php

namespace App\Http\Middleware;

use App\Support\SchemaRepair;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Runs the additive schema repair before admin settings pages load or save.
 * A failure never blocks the request: the page keeps its normal behaviour and
 * the problem is written to the log instead.
 */
class RepairDatabaseSchema
{
    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            SchemaRepair::repair();
        } catch (Throwable $e) {
            Log::error('Schema repair middleware failed: ' . $e->getMessage());
        }

        return $next($request);
    }
}
