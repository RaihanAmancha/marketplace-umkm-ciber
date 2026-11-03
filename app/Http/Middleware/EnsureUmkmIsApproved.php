<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Blocks UMKM features until the business profile has been approved.
 * The profile & document pages themselves stay accessible so the member
 * can complete or revise their registration.
 */
class EnsureUmkmIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->isUmkmMember()) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        if (! $user->hasApprovedUmkm()) {
            return redirect()
                ->route('umkm.profile.show')
                ->with('warning', 'Fitur ini tersedia setelah profil UMKM Anda disetujui.');
        }

        return $next($request);
    }
}
