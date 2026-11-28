<?php

namespace App\Http\Controllers;

use App\Enums\ResumeVersion;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ResumeController extends Controller
{
    /**
     * Show the interactive terminal resume.
     */
    public function show(): View
    {
        $resume = config('resume');
        $lastUpdated = Carbon::parse($resume['last_updated']);
        $canonicalUrl = rtrim(config('app.url'), '/').route('resume', absolute: false);

        return view('resume', [
            'resume' => $resume,
            'lastUpdated' => $lastUpdated,
            'canonicalUrl' => $canonicalUrl,
            'versions' => ResumeVersion::cases(),
            'structuredData' => $this->structuredData($resume, $lastUpdated, $canonicalUrl),
            'terminalData' => [
                ...collect($resume)->only(['introduction', 'experience', 'projects', 'education', 'languages', 'interests'])->all(),
                'lastUpdated' => $lastUpdated->format('j F Y'),
                'versions' => array_column(ResumeVersion::cases(), 'value'),
            ],
        ]);
    }

    /**
     * Stream the PDF of the requested resume version.
     *
     * The PDFs duplicate the resume page, so they are kept out of search results.
     */
    public function pdf(ResumeVersion $version): BinaryFileResponse
    {
        return response()->file($version->path(), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"{$version->fileName()}\"",
            'X-Robots-Tag' => 'noindex',
        ]);
    }

    /**
     * Build the schema.org ProfilePage describing the resume owner.
     *
     * @param  array<string, mixed>  $resume
     * @return array<string, mixed>
     */
    private function structuredData(array $resume, Carbon $lastUpdated, string $canonicalUrl): array
    {
        $person = $resume['person'];

        return [
            '@context' => 'https://schema.org',
            '@type' => 'ProfilePage',
            'url' => $canonicalUrl,
            'dateModified' => $lastUpdated->toDateString(),
            'mainEntity' => [
                '@type' => 'Person',
                'name' => $person['name'],
                'jobTitle' => $person['job_title'],
                'description' => $resume['introduction'],
                'url' => $canonicalUrl,
                'email' => "mailto:{$person['email']}",
                'telephone' => $person['phone'],
                'address' => [
                    '@type' => 'PostalAddress',
                    'postalCode' => $person['postal_code'],
                    'addressLocality' => $person['locality'],
                    'addressCountry' => $person['country'],
                ],
                'sameAs' => [$person['linkedin'], $person['github']],
                'worksFor' => collect($resume['experience'])
                    ->filter(fn (array $position): bool => str_ends_with($position['period'], 'Current'))
                    ->map(fn (array $position): array => ['@type' => 'Organization', 'name' => $position['organization']])
                    ->values()
                    ->all(),
                'alumniOf' => collect($resume['education'])
                    ->map(fn (array $education): array => ['@type' => 'CollegeOrUniversity', 'name' => $education['school']])
                    ->all(),
                'knowsAbout' => collect($resume['skills'])->flatten()->all(),
                'knowsLanguage' => array_column($resume['languages'], 'name'),
            ],
        ];
    }
}
