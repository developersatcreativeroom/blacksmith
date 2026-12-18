<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\ProductCategory;

class SitemapService
{
    // Build every URL grouped by section, for the HTML listing and the XML feed
    public function getGroupedUrls(): array
    {
        $groups = [];

        $pages = collect(config('constants.SITEMAP_PAGES', []));
        $groups['Pages'] = $pages->except('categories')->map(function (string $label, string $key) {
            return [
                'label'      => $label,
                'url'        => route(str_contains($key, '.') ? $key : $key . '.index'),
                'updated_at' => null,
            ];
        })->values()->all();

        $groups[$pages->get('categories', 'Product Categories')] = ProductCategory::where('is_active', 1)
            ->orderBy('id')
            ->get(['slug', 'name', 'updated_at'])
            ->map(fn ($category) => [
                'label'      => $category->name,
                'url'        => route('products.index', ['category_uuid' => $category->slug]),
                'updated_at' => $category->updated_at,
            ])->all();

        // Products are listed as cards on their category pages, so they have no URLs of their own.

        $groups['Blogs'] = Blog::where('type', 'blog')
            ->where('is_active', 1)
            ->orderByDesc('id')
            ->get(['uuid', 'title', 'updated_at'])
            ->map(fn ($blog) => [
                'label'      => $blog->title,
                'url'        => route('blogs.details', ['uuid' => $blog->uuid]),
                'updated_at' => $blog->updated_at,
            ])->all();

        $groups['Events'] = Blog::where('type', 'trade')
            ->where('is_active', 1)
            ->orderByDesc('id')
            ->get(['slug', 'title', 'updated_at'])
            ->map(fn ($event) => [
                'label'      => $event->title,
                'url'        => route('events.details', $event->slug),
                'updated_at' => $event->updated_at,
            ])->all();

        return $groups;
    }

    // Flat list, used to render sitemap.xml
    public function getFlatUrls(): array
    {
        return collect($this->getGroupedUrls())->flatten(1)->all();
    }

    public function countUrls(): int
    {
        return count($this->getFlatUrls());
    }

    // Regenerate the static public/sitemap.xml file
    public function generateFile(): string
    {
        $xml = view('frontend.sitemap.xml', [
            'urls' => $this->getFlatUrls(),
        ])->render();

        $path = public_path('sitemap.xml');

        file_put_contents($path, $xml);

        return $path;
    }
}
