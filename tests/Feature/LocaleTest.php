<?php

use App\Models\User;

it('uses the default locale when nothing was chosen', function () {
    $this->get(route('login'))->assertOk()->assertSee('<html lang="en"', false);
});

it('remembers a guest choice in the session', function () {
    $this->post(route('locale.update'), ['locale' => 'ar'])->assertRedirect();

    $this->get(route('login'))->assertSee('<html lang="ar"', false)->assertSee(__('Log in', locale: 'ar'));
});

it('saves the choice on the signed-in user', function () {
    $user = actingAsAdmin();

    $this->post(route('locale.update'), ['locale' => 'ar'])->assertRedirect();

    expect($user->fresh()->locale)->toBe('ar');
});

it('applies the user choice on every request, across sessions', function () {
    $user = actingAsAdmin();
    $user->update(['locale' => 'ar']);

    $this->flushSession();

    $this->get(route('dashboard'))->assertOk()->assertSee('<html lang="ar"', false);
    expect(app()->getLocale())->toBe('ar');
});

it('rejects locales the app does not offer', function () {
    $user = actingAsAdmin();

    $this->post(route('locale.update'), ['locale' => 'fr'])->assertSessionHasErrors('locale');

    expect($user->fresh()->locale)->toBeNull();
});

it('lets users without any permission change their language', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('locale.update'), ['locale' => 'ar'])->assertRedirect();

    expect($user->fresh()->locale)->toBe('ar');
});
