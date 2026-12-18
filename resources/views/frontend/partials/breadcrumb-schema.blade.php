@php
    $currentUrl = url()->current();
    $company = ['Company', route('about.index')];
    $productsPage = ['Products', route('products.index')];
    $catalogueLibrary = ['Catalogue Library', route('catalogue-library.index')];

    $trail = match (request()->route()?->getName()) {
        'about.index' => [['About Us', $currentUrl]],
        'capabilities.index' => [['Capabilities', $currentUrl]],
        'contact.index', 'enquiries.index' => [['Contact Us', $currentUrl]],
        'gallery.index' => [$company, ['Gallery', $currentUrl]],
        'videos.index' => [$company, ['Videos', $currentUrl]],
        'careers.index' => [$company, ['Careers', $currentUrl]],
        'blogs.index' => [['Blog', $currentUrl]],
        'blogs.details' => isset($blog) ? [
            ['Blogs', route('blogs.index')],
            [$blog->title, $currentUrl],
        ] : [],
        'events.index' => [['Trade Events', $currentUrl]],
        'events.details' => isset($event) ? [
            ['Trade Events', route('events.index')],
            [$event->title, $currentUrl],
        ] : [],
        'products.index' => isset($category)
            ? [$productsPage, [$category->name, $currentUrl]]
            : [$productsPage],
        'products.details' => isset($product->category) ? [
            $productsPage,
            [$product->category->name, route('products.index', ['category_uuid' => $product->category->slug])],
            [$product->name, $currentUrl],
        ] : [],
        'catalogue-library.index' => [$catalogueLibrary],
        'catalogue-library.view' => isset($catalogue)
            ? [$catalogueLibrary, [$catalogue['title'], $currentUrl]]
            : [],
        'catalogues.view' => [$catalogueLibrary, ['E-Catalogue', $currentUrl]],
        'sitemap.index' => [['Sitemap', $currentUrl]],
        default => [],
    };
@endphp

@if ($trail)
    @php
        array_unshift($trail, ['Home', route('home.index')]);
        $items = [];

        foreach ($trail as $index => [$label, $itemUrl]) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $label,
                'item' => $itemUrl,
            ];
        }

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items,
        ];
    @endphp
    <script type="application/ld+json">{!! \Illuminate\Support\Js::encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES) !!}</script>
@endif
