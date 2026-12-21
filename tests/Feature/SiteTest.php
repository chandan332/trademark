<?php

use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(fn () => $this->withoutVite());

$validLead = fn (array $overrides = []) => array_merge([
    'category' => 'TRADEMARK_REGISTRATION',
    'name' => 'Asha Verma',
    'phone' => '9876543210',
    'state' => 'Goa',
], $overrides);

it('serves every public page', function (string $path) {
    $this->get($path)->assertOk();
})->with(['/', '/about', '/contact', '/trademark', '/copyright', '/privacy', '/terms', '/refund', '/login']);

it('no longer has a GST page', function () {
    $this->get('/gst-registration')->assertNotFound();
});

it('sends security headers', function () {
    $this->get('/')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
});

it('stores a lead and shows the thank-you page once', function () use ($validLead) {
    $this->post('/lead', $validLead())->assertRedirect(route('thankyou'));

    expect(Lead::where('phone', '9876543210')->exists())->toBeTrue();
    $this->get(route('thankyou'))->assertOk()->assertSee('Application received');
});

it('sends direct thank-you visits home so ad conversions are not counted', function () {
    $this->get('/thank-you')->assertRedirect('/');
});

it('rejects invalid leads', function (array $overrides) use ($validLead) {
    $this->post('/lead', $validLead($overrides))->assertSessionHasErrors();

    expect(Lead::count())->toBe(0);
})->with([
    'removed GST category' => [['category' => 'GST_REGISTRATION']],
    'short phone' => [['phone' => '12345']],
    'letters in phone' => [['phone' => '98765abcde']],
    'missing state' => [['state' => '']],
    'honeypot filled' => [['website' => 'http://spam.example']],
]);

it('limits how many leads one visitor can send per minute', function () use ($validLead) {
    foreach (range(1, 5) as $i) {
        $this->post('/lead', $validLead(['phone' => '987654321'.$i]))->assertRedirect();
    }

    $this->post('/lead', $validLead(['phone' => '9876543219']))->assertTooManyRequests();
});
