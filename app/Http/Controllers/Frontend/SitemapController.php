<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\SitemapService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    // HTML page listing every sitemap URL, grouped by section
    public function index(SitemapService $sitemap)
    {
        $groups = $sitemap->getGroupedUrls();

        return view('frontend.sitemap.index', compact('groups'));
    }

    // XML feed for search engines
    public function xml(SitemapService $sitemap): Response
    {
        $urls = $sitemap->getFlatUrls();

        return response()
            ->view('frontend.sitemap.xml', compact('urls'))
            ->header('Content-Type', 'text/xml');
    }
}
