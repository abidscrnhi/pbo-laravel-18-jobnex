<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
/** Role-based access control (Materi L). Usage: ->middleware('role:hrd') */
class RoleMiddleware {
    public function handle(Request $request, Closure $next, string ...$roles): mixed {
        if (!$request->user() || !in_array($request->user()->role, $roles, true)) {
            abort(403, 'Akses ditolak. Role Anda tidak memiliki izin membuka halaman ini.');
        }
        return $next($request);
    }
}
