<?php

namespace App\Http\Middleware;

use App\Models\AccessLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if ($request->isMethod('GET') && $response->isSuccessful() && ! $request->is('admin/acessos*')) {
            AccessLog::create([
                'user_id' => $request->user()?->id,
                'path' => substr($request->path(), 0, 255),
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 1000),
            ]);
        }
        return $response;
    }
}
