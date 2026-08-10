<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
 * Every route in the admin group is gated by `auth` + `admin`. Guests are
 * redirected to login; authenticated non-admins get 403; admins get through.
 * The route list is pulled from the router so a new admin route can't slip in
 * unguarded without this test noticing.
 *
 * @return list<string> parameterless admin GET route URIs
 */
function adminGetRoutes(): array
{
    return collect(Route::getRoutes()->getRoutes())
        ->filter(fn ($route) => str_starts_with((string) $route->getName(), 'admin.'))
        ->filter(fn ($route) => in_array('GET', $route->methods(), true))
        ->filter(fn ($route) => empty($route->parameterNames()))
        ->map(fn ($route) => '/'.ltrim($route->uri(), '/'))
        ->unique()
        ->values()
        ->all();
}

it('has admin routes to guard', function () {
    expect(adminGetRoutes())->not->toBeEmpty();
});

it('redirects guests from admin routes to login', function () {
    foreach (adminGetRoutes() as $uri) {
        $this->get($uri)->assertRedirect('/login');
    }
});

it('forbids authenticated non-admins from admin routes', function () {
    $user = User::factory()->create(['is_admin' => false]);

    foreach (adminGetRoutes() as $uri) {
        $this->actingAs($user)->get($uri)->assertForbidden();
    }
});

it('allows admins through to admin routes', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    foreach (adminGetRoutes() as $uri) {
        // baseResponse->getStatusCode() works for streamed responses (CSV export) too.
        $status = $this->actingAs($admin)->get($uri)->baseResponse->getStatusCode();

        expect($status)->not->toBe(403, "Admin was forbidden from {$uri}");
        expect($status)->not->toBe(302, "Admin was redirected from {$uri}");
    }
});
