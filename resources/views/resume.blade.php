@extends('layouts.app')

@section('description', $resume['seo']['description'])

@push('head')
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <meta property="og:type" content="profile">
    <meta property="og:site_name" content="{{ $resume['person']['name'] }}">
    <meta property="og:title" content="{{ $resume['person']['name'] }} – {{ $resume['person']['job_title'] }}">
    <meta property="og:description" content="@yield('description')">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ rtrim(config('app.url'), '/') }}/images/og-image.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Terminal showing the resume of {{ $resume['person']['name'] }}">
    <meta property="og:locale" content="en_US">
    <meta property="profile:first_name" content="Loïc">
    <meta property="profile:last_name" content="Charrière">
    <meta name="twitter:card" content="summary_large_image">

    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@push('scripts')
    @vite('resources/js/resume.js')
@endpush

@section('content')
    <div id="resume" class="resume">
        <a class="skip-link" href="#resume-text">Skip to the text version of the resume</a>

        <div class="container">
            <div id="terminal" class="bash-shell" role="region" aria-label="Interactive terminal resume"></div>
        </div>

        {{-- Readable resume for search engines, screen readers and visitors without JavaScript. --}}
        <main id="resume-text" class="container resume-document" tabindex="-1">
            <header>
                <h1>{{ $resume['person']['name'] }}</h1>
                <p>{{ $resume['person']['job_title'] }} in {{ $resume['person']['locality'] }}</p>
                <p>{{ $resume['introduction'] }}</p>
                <p>Last updated on <time datetime="{{ $lastUpdated->toDateString() }}">{{ $lastUpdated->format('j F Y') }}</time>.</p>
                <p>
                    PDF version:
                    @foreach ($versions as $version)
                        <a href="{{ route('resume.pdf', $version) }}">{{ $version->value }}</a>@if (! $loop->last) | @endif
                    @endforeach
                </p>
            </header>

            <section>
                <h2>Contact</h2>
                <address>
                    <a class="simple" href="mailto:{{ $resume['person']['email'] }}">{{ $resume['person']['email'] }}</a><br>
                    <a class="simple" href="tel:{{ $resume['person']['phone'] }}">{{ $resume['person']['phone_display'] }}</a><br>
                    {{ $resume['person']['postal_code'] }} {{ $resume['person']['locality'] }}<br>
                    <a href="{{ $resume['person']['linkedin'] }}" rel="me">LinkedIn</a> |
                    <a href="{{ $resume['person']['github'] }}" rel="me">GitHub</a>
                </address>
            </section>

            <section>
                <h2>Experience</h2>
                @foreach ($resume['experience'] as $position)
                    <article>
                        <h3>{{ $position['title'] }}</h3>
                        <p>{{ $position['period'] }}</p>
                        <p>{{ $position['description'] }}</p>
                    </article>
                @endforeach
            </section>

            <section>
                <h2>Projects</h2>
                @foreach ($resume['projects'] as $project)
                    <article>
                        <h3>{{ $project['title'] }}</h3>
                        @if ($project['link'])
                            <p><a href="{{ $project['link']['url'] }}">{{ $project['link']['label'] }}</a></p>
                        @endif
                        @if ($project['summary'])
                            <p>{{ $project['summary'] }}</p>
                        @endif
                        <ul>
                            @foreach ($project['points'] as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </section>

            <section>
                <h2>Education</h2>
                @foreach ($resume['education'] as $education)
                    <article>
                        <h3>{{ $education['degree'] }}</h3>
                        <p>{{ $education['school'] }}, {{ $education['period'] }}@if ($education['note']) ({{ $education['note'] }})@endif</p>
                    </article>
                @endforeach
            </section>

            <section>
                <h2>Skills</h2>
                <p>{{ collect($resume['skills'])->flatten()->join(', ') }}</p>
            </section>

            <section>
                <h2>Languages</h2>
                <ul>
                    @foreach ($resume['languages'] as $language)
                        <li>{{ $language['name'] }}: {{ $language['level'] }}%</li>
                    @endforeach
                </ul>
            </section>

            <section>
                <h2>Interests</h2>
                <ul>
                    @foreach ($resume['interests']['items'] as $interest)
                        <li>{{ $interest }}</li>
                    @endforeach
                </ul>
                <p>{{ $resume['interests']['summary'] }}</p>
            </section>
        </main>

        <script type="application/json" id="resume-data">@json($terminalData)</script>

        <template id="greetings">
    __  ___      ____
   /  |/  /_  __/ __ \___  _______  ______ ___  ___
  / /|_/ / / / / /_/ / _ \/ ___/ / / / __ `__ \/ _ \
 / /  / / /_/ / _, _/  __(__  ) /_/ / / / / / /  __/
/_/  /_/\__, /_/ |_|\___/____/\__,_/_/ /_/ /_/\___/
       /____/                         Loïc Charrière
        </template>

        <template id="cmd-contact">
            <div class="grid">
                <span class="cell md-3">
                    {{ str_replace(' ', '_', $resume['person']['job_title']) }}<br>
                    <a class="simple" href="mailto:{{ $resume['person']['email'] }}">{{ $resume['person']['email'] }}</a>
                </span>
                <span class="cell md-3">
                    <a class="simple" href="tel:{{ $resume['person']['phone'] }}">{{ $resume['person']['phone_display'] }}</a><br>
                    {{ $resume['person']['postal_code'] }} {{ $resume['person']['locality'] }}
                </span>
                <span class="cell md-3">
                    <a href="{{ $resume['person']['linkedin'] }}" target="_blank" rel="noopener">{{ Str::after($resume['person']['linkedin'], 'linkedin.com') }}</a><br>
                    <a href="{{ $resume['person']['github'] }}" target="_blank" rel="noopener">{{ Str::after($resume['person']['github'], 'https://') }}</a>
                </span>
            </div>
        </template>

        <template id="cmd-skills">
            <div class="grid">
                @foreach ($resume['skills'] as $column)
                    <span class="cell sm-5 md-2">{!! collect($column)->map(fn (string $skill): string => e($skill))->join('<br>') !!}</span>
                @endforeach
            </div>
        </template>

        <template id="cmd-list">
            <div class="grid grid-padded">
                <span class="cell md-4">
                    <button class="btn-cmd" data-cmd="clear">clear</button><br>
                    <div>compile [{!! collect($versions)->map(fn ($version): string => '<button class="btn-cmd" data-cmd="compile '.$version->value.'">'.$version->value.'</button>')->join('|') !!}]</div>
                    <button class="btn-cmd" data-cmd="contact">contact</button><br>
                    <button class="btn-cmd" data-cmd="education">education</button>
                </span>
                <span class="cell md-4">
                    <button class="btn-cmd" data-cmd="experience">experience</button><br>
                    <button class="btn-cmd" data-cmd="help">help</button><br>
                    <button class="btn-cmd" data-cmd="interests">interests</button><br>
                    <button class="btn-cmd" data-cmd="languages">languages</button>
                </span>
                <span class="cell md-4">
                    <button class="btn-cmd" data-cmd="projects">projects</button><br>
                    <button class="btn-cmd" data-cmd="resume">resume</button><br>
                    <button class="btn-cmd" data-cmd="skills">skills</button>
                </span>
            </div>
        </template>
    </div>
@endsection
