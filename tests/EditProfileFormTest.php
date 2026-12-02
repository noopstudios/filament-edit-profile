<?php

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use NoopStudios\FilamentEditProfile\Livewire\EditProfileForm;
use NoopStudios\FilamentEditProfile\Tests\Fixtures\User;

beforeEach(function () {
    Filament::setCurrentPanel('admin');
    Notification::fake();
});

function makeUser(string $email): User
{
    return User::create(['name' => 'Test', 'email' => $email, 'password' => 'password']);
}

it('rejects a case variant of another user\'s email', function () {
    makeUser('ana@example.com');

    $this->actingAs(makeUser('bruno@example.com'));

    Livewire::test(EditProfileForm::class)
        ->set('data.email', 'Ana@Example.com')
        ->call('updateProfile')
        ->assertHasErrors(['data.email' => 'unique']);

    Notification::assertNothingSent();
});

it('does not treat a case-only change of the own email as a change', function () {
    $user = makeUser('ana@example.com');

    $this->actingAs($user);

    Livewire::test(EditProfileForm::class)
        ->set('data.email', 'Ana@Example.com')
        ->call('updateProfile')
        ->assertHasNoErrors();

    Notification::assertNothingSent();
    expect($user->fresh()->email)->toBe('ana@example.com');
});
