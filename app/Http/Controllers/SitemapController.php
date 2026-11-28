<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * List the indexable pages for search engines.
     */
    public function __invoke(): Response
    {
        return response()
            ->view('sitemap', [
                'urls' => [
                    ['loc' => route('resume'), 'lastmod' => config('resume.last_updated')],
                ],
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
