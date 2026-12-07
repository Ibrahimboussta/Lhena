<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        if ($request->user()->hasVerifiedEmail()) {
            $targetRoute = $request->user()->role === 'admin'
                ? route('admin.overview', absolute: false)
                : route('dashboard', absolute: false);

            return redirect()->intended($targetRoute);
        }

        $cooldownSeconds = RateLimiter::availableIn('verification-resend:'.$request->user()->id);

        return view('auth.verify-email', [
            'cooldownSeconds' => max(0, $cooldownSeconds),
        ]);
    }
}
