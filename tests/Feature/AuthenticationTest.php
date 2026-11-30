<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to the login form before accessing books', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Login Praktikum')
        ->assertSee('name="_token"', false);

    $this->get(route('buku.index'))
        ->assertRedirect(route('login'));
});

test('invalid credentials return a generic error without authenticating', function () {
    $user = User::factory()->create([
        'email' => 'student@example.test',
        'password' => 'correct-password',
    ]);

    $this->from(route('login'))
        ->post(route('login.proses'), [
            'email' => $user->email,
            'password' => 'incorrect-password',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors(['email'])
        ->assertSessionHas('_old_input.email', $user->email)
        ->assertSessionMissing('_old_input.password');

    $this->assertGuest();
});

test('authenticated users can view books and logout ends their session', function () {
    $user = User::factory()->create([
        'name' => 'Mahasiswa Uji',
        'password' => 'correct-password',
    ]);

    $this->post(route('login.proses'), [
        'email' => $user->email,
        'password' => 'correct-password',
    ])->assertRedirect(route('buku.index'));

    $this->assertAuthenticatedAs($user);

    $this->get(route('buku.index'))
        ->assertOk()
        ->assertSee('Masuk sebagai Mahasiswa Uji')
        ->assertSee('name="_token"', false);

    $this->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
    $this->get(route('buku.index'))
        ->assertRedirect(route('login'));
});
