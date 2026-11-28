<?php

use App\Enums\ResumeVersion;

it('redirects the home page to the resume permanently', function () {
    $this->get('/')->assertRedirect('/resume')->assertStatus(301);
});

it('shows the terminal resume', function () {
    $this->get(route('resume'))
        ->assertOk()
        ->assertSee('id="terminal"', false)
        ->assertSee('id="cmd-list"', false)
        ->assertSee('id="resume-data"', false)
        ->assertSee('<title>Loïc Charrière – Software Engineer in Biel/Bienne</title>', false);
});

it('lets keyboard and screen reader users skip the terminal to the text version', function () {
    $this->get(route('resume'))
        ->assertOk()
        ->assertSeeInOrder([
            '<a class="skip-link" href="#resume-text">',
            'role="region" aria-label="Interactive terminal resume"',
            '<main id="resume-text"',
        ], false);
});

it('renders the resume content as semantic html for search engines', function () {
    $this->get(route('resume'))
        ->assertOk()
        ->assertSee('<h1>Loïc Charrière</h1>', false)
        ->assertSee('<h2>Experience</h2>', false)
        ->assertSee('Argon XR')
        ->assertSee('Bern University of Applied Sciences');
});

it('exposes canonical and social sharing metadata', function () {
    $url = rtrim(config('app.url'), '/').'/resume';

    $this->get(route('resume'))
        ->assertSee('<link rel="canonical" href="'.$url.'">', false)
        ->assertSee('<meta property="og:url" content="'.$url.'">', false)
        ->assertSee('property="og:image"', false)
        ->assertSee('name="twitter:card" content="summary_large_image"', false);
});

it('exposes the person as json-ld structured data', function () {
    $html = $this->get(route('resume'))->getContent();

    preg_match('#<script type="application/ld\+json">(.+?)</script>#s', $html, $matches);
    $data = json_decode($matches[1] ?? '', true);

    expect($data['@type'])->toBe('ProfilePage')
        ->and($data['mainEntity']['@type'])->toBe('Person')
        ->and($data['mainEntity']['name'])->toBe('Loïc Charrière')
        ->and($data['mainEntity']['sameAs'])->toContain(config('resume.person.linkedin'), config('resume.person.github'));
});

it('serves every resume version as an inline pdf', function (ResumeVersion $version) {
    $response = $this->get(route('resume.pdf', $version));

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/pdf')
        ->assertHeader('Content-Disposition', "inline; filename=\"{$version->fileName()}\"")
        ->assertHeader('X-Robots-Tag', 'noindex');

    expect($response->baseResponse->getFile()->getPathname())->toBe($version->path());
})->with(ResumeVersion::cases());

it('returns a terminal styled 404 for an unknown resume version', function () {
    $this->get('/resume/unknown')
        ->assertNotFound()
        ->assertSee('No such file or directory');
});

it('returns a 404 for unknown pages', function () {
    $this->get('/unknown-page')->assertNotFound();
});
