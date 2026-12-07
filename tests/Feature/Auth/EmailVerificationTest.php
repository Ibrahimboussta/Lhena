<?php

use App\Models\User;
use App\Notifications\CustomVerifyEmailNotification;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;

test('email verification screen can be rendered for unverified users', function () {
    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->get('/verify-email');

    $response->assertStatus(200);
    $response->assertSee($user->email);
});

test('verified users visiting verification screen are redirected to dashboard', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/verify-email');

    $response->assertRedirect(route('dashboard', absolute: false));
});

test('unverified users are blocked from protected pages and API requests', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)->get('/dashboard')->assertRedirect(route('verification.notice'));
    $this->actingAs($user)->get('/agency/overview')->assertRedirect(route('verification.notice'));
    $this->actingAs($user)->get('/profile')->assertRedirect(route('verification.notice'));
    $this->actingAs($user)->get('/publier-annonce')->assertRedirect(route('verification.notice'));

    $this->actingAs($user)->getJson('/dashboard')->assertStatus(403);
    $this->actingAs($user)->getJson('/profile')->assertStatus(403);
    $this->actingAs($user)->postJson('/reviews', [])->assertStatus(403);
    $this->actingAs($user)->postJson('/proprtie/post', [])->assertStatus(403);
});

test('unverified admin is blocked from admin routes', function () {
    $admin = User::factory()->unverified()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get('/9x2k8p5q1r7s3t6v0w4y9z2a8b5c1d7e3f6g0h4i9j2k8l5m1n7o3p6q0r4s9t2u8v5w1x7y3z6a/overview')
        ->assertRedirect(route('verification.notice'));
});

test('email can be verified with valid signed link and grants platform access', function () {
    $user = User::factory()->unverified()->create();

    Event::fake([Verified::class]);

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1($user->email)]
    );

    $response = $this->actingAs($user)->get($verificationUrl);

    Event::assertDispatched(Verified::class);
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
    $response->assertRedirect(route('dashboard', absolute: false).'?verified=1');
    $response->assertSessionHas('verified_success');

    $this->actingAs($user->fresh())->get('/dashboard')->assertOk();
    $this->actingAs($user->fresh())->get('/agency/overview')->assertOk();
    $this->actingAs($user->fresh())->get('/profile')->assertOk();
});

test('expired verification links are rejected', function () {
    $user = User::factory()->unverified()->create();

    $expiredUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->subMinutes(5),
        ['id' => $user->id, 'hash' => sha1($user->email)]
    );

    $response = $this->actingAs($user)->get($expiredUrl);

    $response->assertStatus(403);
    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});

test('email is not verified with invalid hash or wrong user', function () {
    $user = User::factory()->unverified()->create();
    $otherUser = User::factory()->unverified()->create();

    $wrongHashUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1('wrong-email')]
    );

    $this->actingAs($user)->get($wrongHashUrl)->assertStatus(403);
    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();

    $validUrlForUser = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1($user->email)]
    );

    $this->actingAs($otherUser)->get($validUrlForUser)->assertStatus(403);
    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});

test('resending verification email works and enforces cooldown', function () {
    Notification::fake();

    $user = User::factory()->unverified()->create();
    RateLimiter::clear('verification-resend:'.$user->id);

    $firstResponse = $this->actingAs($user)->post(route('verification.send'));
    $firstResponse->assertRedirect();
    $firstResponse->assertSessionHas('status', 'verification-link-sent');

    Notification::assertSentTo($user, CustomVerifyEmailNotification::class, function ($notification) use ($user) {
        $mail = $notification->toMail($user);
        $rendered = (string) $mail->render();

        return str_contains($rendered, 'SorvaRent')
            && str_contains($rendered, route('verification.verify', ['id' => $user->id, 'hash' => sha1($user->email)], false));
    });

    $secondResponse = $this->actingAs($user)->post(route('verification.send'));
    $secondResponse->assertRedirect();
    $secondResponse->assertSessionHasErrors('resend');

    Notification::assertSentToTimes($user, CustomVerifyEmailNotification::class, 1);
});

test('already verified link revisit does not dispatch verified event again', function () {
    $user = User::factory()->create();

    Event::fake([Verified::class]);

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1($user->email)]
    );

    $response = $this->actingAs($user)->get($verificationUrl);

    Event::assertNotDispatched(Verified::class);
    $response->assertRedirect(route('dashboard', absolute: false).'?verified=1');
});

test('unverified user clicking verification link while logged out is verified right after login', function () {
    $user = User::factory()->unverified()->create();

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1($user->email)]
    );

    $this->get($verificationUrl)->assertRedirect(route('login', absolute: false));

    $loginResponse = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $loginResponse->assertRedirect($verificationUrl);
    $this->get($verificationUrl)->assertRedirect(route('dashboard', absolute: false).'?verified=1');
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});
