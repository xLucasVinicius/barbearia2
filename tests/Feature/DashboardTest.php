<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('each role is sent to its own home page', function (string $state, string $home) {
    $user = User::factory()->{$state}()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route($home));
})->with([
    'dono' => ['owner', 'owner.dashboard'],
    'barbeiro' => ['barber', 'schedule'],
]);

test('clients are sent to their appointments', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertRedirect(route('client.appointments'));
});
