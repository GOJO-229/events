<?php

use App\Models\Utilisateur;

test('profile page is displayed', function () {
    $user = Utilisateur::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = Utilisateur::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'nom' => 'Doe',
            'prenom' => 'John',
            'tel' => '0102030405',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('test@example.com', $user->email);
});

test('email stays the same when unchanged', function () {
    $user = Utilisateur::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'nom' => 'Doe',
            'prenom' => 'John',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');
});

test('user can delete their account', function () {
    $user = Utilisateur::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = Utilisateur::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});
