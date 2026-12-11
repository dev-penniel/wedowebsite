<?php

use App\Models\User;

test('guests are redirected from the admin area to the login page', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/posts')->assertRedirect('/admin/login');
});

test('an administrator can sign in and reach the dashboard', function () {
    $admin = adminUser(['email' => 'owner@example.com', 'password' => 'secret-password']);

    $this->post('/admin/login', [
        'email' => 'owner@example.com',
        'password' => 'secret-password',
    ])->assertRedirect('/admin');

    $this->assertAuthenticatedAs($admin);

    $this->get('/admin')->assertOk();
    $this->get('/admin/posts')->assertOk();
    $this->get('/admin/pages')->assertOk();
    $this->get('/admin/settings/general')->assertOk();
    $this->get('/admin/users')->assertOk();
});

test('an editor can manage content but not workspace settings or users', function () {
    $editor = editorUser(['email' => 'editor@example.com', 'password' => 'secret-password']);

    $this->actingAs($editor);

    $this->get('/admin')->assertOk();
    $this->get('/admin/posts')->assertOk();
    $this->get('/admin/inquiries')->assertOk();

    $this->get('/admin/settings/general')->assertForbidden();
    $this->get('/admin/navigation')->assertForbidden();
    $this->get('/admin/redirects')->assertForbidden();
    $this->get('/admin/users')->assertForbidden();
    $this->get('/admin/analytics')->assertForbidden();
});

test('accounts without an admin role cannot sign in', function () {
    $user = User::factory()->create([
        'email' => 'visitor@example.com',
        'password' => 'secret-password',
        'role' => 'customer',
        'is_admin' => false,
    ]);

    $this->post('/admin/login', [
        'email' => $user->email,
        'password' => 'secret-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('an authenticated administrator can sign out', function () {
    $admin = adminUser();

    $this->actingAs($admin)
        ->post('/admin/logout')
        ->assertRedirect('/');

    $this->assertGuest();
});

test('repeated bad logins are rate limited', function () {
    adminUser(['email' => 'owner@example.com']);

    for ($i = 0; $i < 6; $i++) {
        $this->post('/admin/login', [
            'email' => 'owner@example.com',
            'password' => 'wrong-password',
        ]);
    }

    $response = $this->post('/admin/login', [
        'email' => 'owner@example.com',
        'password' => 'wrong-password',
    ]);

    expect($response->status())->toBe(429);
});
