<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

/**
 * robots.txt is a route, not a file in public/, because it must name the
 * sitemap by its full URL, and only the running site knows its domain.
 */
class RobotsController extends Controller
{
    public function __invoke(): Response
    {
        $lines = app()->isProduction()
            ? [
                'User-agent: *',
                'Disallow: /admin',
                'Disallow: /account',
                'Disallow: /cart',
                'Disallow: /checkout',
                'Disallow: /dashboard',
                'Disallow: /settings',
                '',
                'Sitemap: '.route('sitemap'),
            ]
            // Keep test and staging copies of the site out of search engines.
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
