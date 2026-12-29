<?php

use App\Models\User;

test('guests visiting home are redirected to the login page', function () {
    $response = $this->get(route('home'));

    $response->assertRedirect(route('login'));
});

test('authenticated users visiting home are redirected to the dashboard', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('home'));

    $response->assertRedirect(route('dashboard'));
});

test('trusted reverse proxy headers generate https redirect urls', function () {
    $response = $this->withHeaders([
        'X-Forwarded-Proto' => 'https',
        'X-Forwarded-Host' => 'rh-cloud.onrender.com',
    ])->get('/');

    $response->assertRedirect('https://rh-cloud.onrender.com/login');
});
