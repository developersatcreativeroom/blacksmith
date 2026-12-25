@php
    $cardImage = $item->image
        ? \App\Helper::fileUrl($item->image)
        : ($item->featuredImage ? \App\Helper::storageUrl($item->featuredImage->path) : asset('assets/frontend/img/no-image.png'));
    $cardIcon = config('constants.PRODUCT_ICONS.' . ($item->category->slug ?? ''), 'fa-cogs');
    $cardWhatsapp = 'https://wa.me/' . preg_replace('/\D/', '', config('constants.address.contact2'))
        . '?text=' . rawurlencode('Hello Blacksmith, I would like a quote for ' . $item->name . '.');
@endphp

<article class="bk-pcard {{ !empty($hideImage) ? 'bk-pcard--noimg' : '' }}" id="{{ $item->slug }}">
    @if (empty($hideImage))
        <button type="button" class="bk-pcard__media bk-pcard__open" data-bs-toggle="modal" data-bs-target="#bkProductModal" data-template="bk-product-{{ $item->id }}" aria-label="Read more about {{ $item->name }}">
            <img src="{{ $cardImage }}" alt="{{ $item->name }}" loading="lazy">
            <span class="bk-pcard__icon"><i class="fal {{ $cardIcon }}"></i></span>
        </button>
    @endif
    <div class="bk-pcard__body">
        @if (!empty($hideImage))
            <span class="bk-pcard__badge"><i class="fal {{ $cardIcon }}"></i></span>
        @endif
        @if (!empty($showCategory) && $item->category)
            <span class="bk-pcard__cat">{{ $item->category->name }}</span>
        @endif
        <h3 class="bk-pcard__title">{{ $item->name }}</h3>
        @if ($item->short_description)
            <p class="bk-pcard__text">{{ $item->short_description }}</p>
        @endif
        @if ($item->description)
            <button type="button" class="bk-pcard__more bk-pcard__open" data-bs-toggle="modal" data-bs-target="#bkProductModal" data-template="bk-product-{{ $item->id }}">
                Read More <i class="bi bi-arrow-right"></i>
            </button>
        @endif
        <div class="bk-pcard__actions">
            <a href="#quote" class="bk-pcard__quote" data-product="{{ $item->name }}" data-product-id="{{ $item->id }}">
                <i class="fal fa-file-invoice"></i> Get Quote
            </a>
            {{-- <a href="{{ $cardWhatsapp }}" target="_blank" rel="noopener" class="bk-pcard__wa" aria-label="Enquire about {{ $item->name }} on WhatsApp">
                <i class="bi bi-whatsapp"></i> WhatsApp
            </a> --}}
        </div>
    </div>

    <template id="bk-product-{{ $item->id }}">
        @if (empty($hideImage))
            <div class="bk-pmodal__media">
                <img src="{{ $cardImage }}" alt="{{ $item->name }}">
            </div>
        @endif
        <div class="bk-pmodal__body">
            @if ($item->category)
                <span class="bk-pcard__cat">{{ $item->category->name }}</span>
            @endif
            <h3 class="bk-pmodal__title">{{ $item->name }}</h3>
            <div class="bk-pr-content">
                {!! $item->description !!}
            </div>
            <div class="bk-pmodal__actions">
                <a href="#quote" class="bk-btn bk-btn--primary" data-product="{{ $item->name }}" data-product-id="{{ $item->id }}">
                    Get Quote <i class="bi bi-arrow-right"></i>
                </a>
                {{-- <a href="{{ $cardWhatsapp }}" target="_blank" rel="noopener" class="bk-btn bk-btn--whatsapp">
                    <i class="bi bi-whatsapp"></i> WhatsApp
                </a> --}}
            </div>
        </div>
    </template>
</article>
