<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

final class BlockDemoUploads
{
    public function handle(Request $request, Closure $next)
    {
        abort_if(config('app.demo_mode') && count($request->files) > 0, 403, 'Unggahan dinonaktifkan dalam demo.');

        return $next($request);
    }
}
