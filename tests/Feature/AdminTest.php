<?php

use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(fn () => $this->withoutVite());

it('keeps the dashboard behind sign-in', function () {
    $this->get('/admin/dashboard')->assertRedirect('/login');
    $this->post('/admin/leads')->assertRedirect('/login');
});

it('sends signed-in admins from the login page to the dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get('/login')
        ->assertRedirect(route('admin.dashboard'));
});

it('signs in with the right password', function () {
    $user = User::factory()->create(['password' => 'correct-horse-9']);

    $this->post('/login', ['email' => $user->email, 'password' => 'correct-horse-9'])
        ->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($user);
});

it('locks out repeated wrong passwords', function () {
    $user = User::factory()->create();

    foreach (range(1, 5) as $i) {
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
    }

    $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertTooManyRequests();
    $this->assertGuest();
});

it('shows the dashboard with lead details', function () {
    Lead::create(['category' => 'CONSULTATION', 'name' => 'Ravi Kumar', 'phone' => '9123456780', 'state' => 'Bihar']);

    $this->actingAs(User::factory()->create())
        ->get('/admin/dashboard')
        ->assertOk()
        ->assertSee('Ravi Kumar')
        ->assertSee('Consultation');
});

it('lets an admin add and edit a lead', function () {
    $this->actingAs(User::factory()->create());

    $this->post('/admin/leads', ['category' => 'COPYRIGHT_REGISTRATION', 'name' => 'Meera', 'phone' => '9000011111', 'state' => 'Kerala'])
        ->assertSessionHasNoErrors();
    $lead = Lead::firstWhere('name', 'Meera');
    expect($lead->category)->toBe('COPYRIGHT_REGISTRATION');

    $this->put("/admin/leads/{$lead->id}", ['category' => 'TRADEMARK_REGISTRATION', 'name' => 'Meera S', 'phone' => '9000011111', 'state' => 'Kerala'])
        ->assertSessionHasNoErrors();
    expect($lead->fresh()->name)->toBe('Meera S');
});

it('toggles whether a lead was called', function () {
    $this->actingAs(User::factory()->create());
    $lead = Lead::create(['category' => 'CONSULTATION', 'name' => 'A', 'phone' => '9000000000', 'state' => 'Goa']);

    $this->patch("/admin/leads/{$lead->id}/toggle-status");

    expect($lead->fresh()->is_contacted)->toBeTrue();
});

it('requires a strong password for new admins and hashes it', function () {
    $this->actingAs(User::factory()->create());

    $this->post('/admin/users', ['name' => 'B', 'email' => 'b@example.com', 'password' => 'short'])
        ->assertSessionHasErrors('password');

    $this->post('/admin/users', ['name' => 'B', 'email' => 'b@example.com', 'password' => 'longenough123'])
        ->assertSessionHasNoErrors();
    expect(User::firstWhere('email', 'b@example.com')->password)->not->toBe('longenough123');
});

it('does not let an admin delete their own account', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->delete("/admin/users/{$user->id}");

    expect(User::find($user->id))->not->toBeNull();
});
