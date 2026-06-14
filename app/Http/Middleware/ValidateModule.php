<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Module;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateModule
{
    public function handle(Request $request, Closure $next): Response
    {
        $module = $request->route('module');

        if (!Module::where('name', $module)->where('is_active', 1)->exists()) {
            abort(404, 'Invalid module');
        }

        return $next($request);
    }
}
