<?php

use Illuminate\Support\Facades\Vite;

beforeEach(function () {
    // The policy is skipped while the Vite dev server runs; ignore a local public/hot file.
    Vite::useHotFile(storage_path('framework/testing/vite.hot'));
});

it('sends security headers with a nonce based content security policy', function () {
    $response = $this->get('http://localhost/resume')->assertOk();

    $response
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin')
        ->assertHeaderMissing('Strict-Transport-Security');

    $policy = $response->headers->get('Content-Security-Policy');

    expect($policy)
        ->toContain("default-src 'self'")
        ->toContain("object-src 'none'")
        ->toContain("frame-ancestors 'none'")
        ->not->toContain('unsafe-eval');

    preg_match("/'nonce-([^']+)'/", $policy, $matches);

    $response->assertSee('<script nonce="'.$matches[1].'">', false);
});

it('enables strict transport security over https', function () {
    $this->get('https://localhost/resume')
        ->assertOk()
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000');
});

it('does not set any cookie', function () {
    $response = $this->get(route('resume'))->assertOk();

    expect($response->headers->getCookies())->toBeEmpty();
});

it('adds security headers to error pages', function () {
    $this->get('/does-not-exist')
        ->assertNotFound()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Content-Security-Policy');
});

it('does not expose the health check route', function () {
    $this->get('/up')->assertNotFound();
});
