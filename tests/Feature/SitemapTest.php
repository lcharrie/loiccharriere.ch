<?php

it('lists the resume page in the sitemap', function () {
    $response = $this->get(route('sitemap'))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

    $sitemap = simplexml_load_string($response->getContent());

    expect($sitemap)->not->toBeFalse()
        ->and((string) $sitemap->url[0]->loc)->toBe(route('resume'))
        ->and((string) $sitemap->url[0]->lastmod)->toBe(config('resume.last_updated'))
        ->and($sitemap->url)->toHaveCount(1);
});
