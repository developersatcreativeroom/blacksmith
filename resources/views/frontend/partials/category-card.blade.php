{{--
    Category tile — image + name only, no price/badge/cart.
    Used on: homepage "Discover our product categories" slider.
    Expects: $category (ProductCategory model)
--}}
<a href="{{ route('products.index', ['category_uuid' => $category->slug]) }}" class="nicon-cat-tile">

    <span class="nicon-cat-tile__thumb">
        @if ($category->image)
            <img src="{{ \App\Helper::fileUrl($category->image) }}" alt="{{ $category->name }}" loading="lazy">
        @else
            <img src="{{ asset('assets/img/no-image.png') }}" alt="No image available" loading="lazy">
        @endif
    </span>

    <span class="nicon-cat-tile__name">{{ $category->name }}</span>

</a>
