<?php

use App\Models\User;
use Laravel\Sanctum\PersonalAccessToken;

test('the admin can log in with a bearer token without starting a cookie session', function () {
    $user = User::factory()->create();

    $response = $this->withHeader('Origin', 'http://localhost:3000')->postJson(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertOk()
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonPath('user.id', $user->id)
        ->assertCookieMissing(config('session.cookie'));
    expect(PersonalAccessToken::findToken($response->json('token'))->tokenable->is($user))->toBeTrue();
});

test('the admin can revoke its bearer token on logout', function () {
    $token = User::factory()->create()->createToken('admin');

    $response = $this->withHeader('Origin', 'http://localhost:3000')
        ->withToken($token->plainTextToken)
        ->postJson(route('logout'));

    $response->assertOk();
    $this->assertModelMissing($token->accessToken);
});

test('admin logout returns 401 without a bearer token', function () {
    $this->withHeader('Origin', 'http://localhost:3000')
        ->postJson(route('logout'))
        ->assertUnauthorized();
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertNoContent();
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertNoContent();
});
