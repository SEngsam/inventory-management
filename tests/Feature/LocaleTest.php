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

it('renders right to left for Arabic and left to right otherwise', function () {
    $user = actingAsAdmin();

    $this->get(route('dashboard'))->assertSee('dir="ltr"', false);

    $user->update(['locale' => 'ar']);

    $this->get(route('dashboard'))->assertSee('dir="rtl"', false);
    $this->get('/missing-page')->assertNotFound()->assertSee('dir="rtl"', false);
});

it('offers every available language in the top bar', function () {
    actingAsAdmin();

    $response = $this->get(route('dashboard'))->assertSee(route('locale.update'), false);

    foreach (config('app.available_locales') as $code => $label) {
        $response->assertSee('value="'.$code.'"', false)->assertSee($label);
    }
});
