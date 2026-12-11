<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Answers 404 for a module switched off in config/site.php, e.g.
 * Route::middleware('module:shop').
 */
class EnsureModuleIsEnabled
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $module): Response
    {
        abort_unless((bool) config("site.modules.{$module}"), 404);

        return $next($request);
    }
}
