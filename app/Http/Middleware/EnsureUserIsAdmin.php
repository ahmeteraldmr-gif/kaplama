<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->is_admin) {
            if ($user !== null) {
                abort(403, 'Bu alana erişim yetkiniz bulunmamaktadır.');
            }

            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
