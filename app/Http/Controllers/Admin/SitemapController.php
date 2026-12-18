<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SitemapService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class SitemapController extends Controller
{
    private $prefix = 'admin.';
    private $folder = 'sitemap.';

    // Manage page: counts per section + sitemap.xml status
    public function index(SitemapService $sitemap)
    {
        $groups = $sitemap->getGroupedUrls();

        $path = public_path('sitemap.xml');

        $lastGenerated = File::exists($path)
            ? File::lastModified($path)
            : null;

        return view(
            $this->prefix . $this->folder . 'index',
            compact('groups', 'lastGenerated')
        );
    }

    // Regenerate the public sitemap.xml file
    public function generate(SitemapService $sitemap)
    {
        try {

            $sitemap->generateFile();

            return redirect()
                ->back()
                ->with('success', 'Sitemap generated successfully.');

        } catch (\Throwable $e) {

            Log::error('Sitemap generate failed', [
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->back()
                ->with('error', 'Sitemap generation failed. Please try again.');
        }
    }
}
