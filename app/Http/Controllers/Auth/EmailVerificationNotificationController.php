<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            $targetRoute = $request->user()->role === 'admin'
                ? route('admin.overview', absolute: false)
                : route('dashboard', absolute: false);

            return redirect()->intended($targetRoute);
        }

        $key = 'verification-resend:'.$request->user()->id;

        if (RateLimiter::tooManyAttempts($key, 1)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors([
                'resend' => __('ui.verification_resend_throttled', ['seconds' => $seconds]),
            ]);
        }

        RateLimiter::hit($key, 60);

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
