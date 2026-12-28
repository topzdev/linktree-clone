<?php

use App\Models\User;

it('does not give out account details on the public profile', function () {
    $this->seed();
    User::create([
        'firstname' => 'Dummy',
        'lastname' => 'User',
        'username' => 'dummyuser',
        'email' => 'dummy.user@example.com',
        'password' => 'DummyPass1!',
    ]);

    $body = $this->getJson('/api/preview/dummyuser')->assertOk()->json();

    expect(array_keys($body))->toBe(['username', 'appearance_settings', 'links', 'socials']);
});
