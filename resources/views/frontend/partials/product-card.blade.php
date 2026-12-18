{{--
    Unified product card partial.
    Used on: products listing, related products, homepage slider.
    Expects: $item (Product model)
--}}
@php
    $detailsUrl = route('products.details', ['category' => $item->category->slug ?? '', 'uuid' => $item->slug]);
@endphp

<div class="nicon-card h-100">

    <a href="{{ $detailsUrl }}" class="nicon-card__thumb" aria-label="{{ $item->name }}">
        @if ($item->image)
            <img src="{{ \App\Helper::fileUrl($item->image) }}" alt="{{ $item->name }}" loading="lazy">
        @else
            <img src="{{ asset('assets/frontend/img/no-image.png') }}" alt="No image available" loading="lazy">
        @endif
    </a>

    <div class="nicon-card__body">

        {{-- <span class="nicon-card__badge">{{ $item->category->name ?? 'Product' }}</span> --}}

        <h3 class="nicon-card__title">
            <a href="{{ $detailsUrl }}">{{ $item->name }}</a>
        </h3>

        <form action="{{ route('cart.submit') }}" method="POST" class="nicon-card__cta">
            @csrf
            <input type="hidden" name="product_id" value="{{ $item->id }}">
            <button type="submit" class="nicon-card__btn">
                <i class="bi bi-bag-plus"></i>
                <span>Add To Cart</span>
            </button>
        </form>

    </div>

</div>
