<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware {
    public function handle(Request $request, Closure $next, ...$roles): Response {
        $u = $request->user();

        if (!$u) {
            return redirect()->route('login');
        }

        // Flatten any comma-delimited role strings
        $allowedRoles = [];
        foreach ($roles as $role) {
            foreach (explode(',', (string)$role) as $r) {
                $trimmed = strtolower(trim($r));
                if ($trimmed !== '') {
                    $allowedRoles[] = $trimmed;
                }
            }
        }

        $userRole = strtolower(trim((string)$u->role));

        // Support alias mappings
        $normalizedUserRole = match ($userRole) {
            'admin', 'admin yayasan' => 'yayasan',
            'kepala sekolah' => 'kepala',
            'wali murid', 'wali siswa' => 'wali',
            default => $userRole,
        };

        $normalizedAllowed = array_map(function ($r) {
            return match ($r) {
                'admin', 'admin yayasan' => 'yayasan',
                'kepala sekolah' => 'kepala',
                'wali murid', 'wali siswa' => 'wali',
                default => $r,
            };
        }, $allowedRoles);

        if (!in_array($normalizedUserRole, $normalizedAllowed, true) && !in_array($userRole, $allowedRoles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
