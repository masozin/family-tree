<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class FamilyAdminMiddleware {
    public function handle(Request $request, Closure $next) {
        if (!auth()->check() || !auth()->user()->hasRole('family_admin')) {
            abort(403, 'Akses ditolak.');
        }
        return $next($request);
    }
}
