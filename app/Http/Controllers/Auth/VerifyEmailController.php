<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        $user = $request->user();
        $targetRoute = $user->role === 'admin'
            ? route('admin.overview', absolute: false)
            : route('dashboard', absolute: false);

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended($targetRoute.'?verified=1')
                ->with('verified_success', __('ui.email_already_verified'));
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return redirect()->intended($targetRoute.'?verified=1')
            ->with('verified_success', __('ui.email_verified_success'));
    }
}
