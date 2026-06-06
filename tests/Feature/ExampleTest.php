<?php

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertRedirect('/login');
});

test('setup page is available before the first user is created', function () {
    $response = $this->get('/setup');

    $response->assertStatus(200);
});

test('first setup user receives the admin role', function () {
    $response = $this->post('/setup', [
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => 'password-secure',
        'password_confirmation' => 'password-secure',
    ]);

    $response->assertRedirect('/dashboard');

    $user = \App\Models\User::query()->where('email', 'admin@example.com')->firstOrFail();

    expect($user->hasRole('admin'))->toBeTrue()
        ->and($user->can('knowledge.ingest'))->toBeTrue()
        ->and($user->can('knowledge.ask'))->toBeTrue();
});
