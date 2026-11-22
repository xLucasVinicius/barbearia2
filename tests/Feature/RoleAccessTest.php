<?php

use App\Enums\Role;
use App\Models\User;

/**
 * Quem pode abrir cada página, por perfil.
 */
dataset('pages', [
    'painel do dono' => ['owner.dashboard', [Role::Owner]],
    'agenda' => ['schedule', [Role::Owner, Role::Barber]],
    'meus agendamentos' => ['client.appointments', [Role::Client]],
]);

test('guests are redirected to login', function (string $route) {
    $this->get(route($route))->assertRedirect(route('login'));
})->with('pages');

test('each page only opens for the allowed roles', function (string $route, array $allowed) {
    foreach (Role::cases() as $role) {
        $user = User::factory()->create(['role' => $role]);

        $response = $this->actingAs($user)->get(route($route));

        in_array($role, $allowed, true)
            ? $response->assertOk()
            : $response->assertForbidden();
    }
})->with('pages');

test('users with unverified email can not open the pages', function (string $route, array $allowed) {
    $user = User::factory()->unverified()->create(['role' => $allowed[0]]);

    $this->actingAs($user)->get(route($route))->assertRedirect(route('verification.notice'));
})->with('pages');

test('the menu only shows the links of the user role', function () {
    $this->actingAs(User::factory()->barber()->create())
        ->get(route('schedule'))
        ->assertSee(route('schedule'))
        ->assertDontSee(route('owner.dashboard'))
        ->assertDontSee(route('client.appointments'));

    $this->actingAs(User::factory()->create())
        ->get(route('client.appointments'))
        ->assertSee(route('client.appointments'))
        ->assertDontSee(route('schedule'))
        ->assertDontSee(route('owner.dashboard'));
});
