<?php

use App\Models\User;

test('an existing user can be made an administrator', function () {
    $user = User::factory()->create(['email' => 'ada@example.com']);

    $this->artisan('app:make-admin', ['email' => 'ada@example.com'])->assertSuccessful();

    expect($user->fresh()->is_admin)->toBeTrue();
});

test('a new administrator is created when the email is unknown', function () {
    $this->artisan('app:make-admin', ['email' => 'new@example.com', '--no-interaction' => true])
        ->expectsOutputToContain('Generated password')
        ->assertSuccessful();

    expect(User::query()->where('email', 'new@example.com')->sole())
        ->is_admin->toBeTrue()
        ->email_verified_at->not->toBeNull();
});
