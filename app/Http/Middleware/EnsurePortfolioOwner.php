<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortfolioOwner
{
    /**
     * Restrict project and inbox management exclusively to the configured portfolio owner.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $ownerEmail = config('portfolio.owner_email');

        // Fallback: if no owner_email is configured, treat user ID 1 as the owner
        $isOwner = $ownerEmail
            ? strcasecmp($user->email, $ownerEmail) === 0
            : $user->id === 1;

        if (! $isOwner) {
            abort(403, 'Access denied. Only the portfolio owner may manage this portfolio.');
        }

        return $next($request);
    }
}
