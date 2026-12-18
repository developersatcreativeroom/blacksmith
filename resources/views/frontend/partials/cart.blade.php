@php

    use Illuminate\Support\Facades\Auth;

    if (Auth::guard('web')->check()) {
         $cartItems = \App\Models\Cart::with('product.category')
            ->where('user_id', Auth::guard('web')->id())
            ->get();

        $cartTotal = $cartItems->sum('total_price');
    } else {
        $cartItems = collect(session('cart', []));

        $cartTotal = $cartItems->sum('total_price');
    }
    
  

@endphp

<div class="cart-menu-right cart-style-1 white-bg">

    <div class="close-icon float-right">

        <a href="javascript:void(0);">

            <i class="fal fa-times"></i>

        </a>

    </div>

    @if ($cartItems->count() > 0)

        <div class="dropdown-cart-products">

            @foreach ($cartItems as $item)
                <div class="product">

                    <div class="product__cart-details">

                        <h5 class="product-title">

                            @if (Auth::guard('web')->check())
                                <a href="{{ route('products.details', ['category'=> $item->product->category->slug,'uuid'=>$item->product->slug]) }}">

                                    {{ $item->product->name }}

                                </a>
                            @else
                                <a href="#">

                                    {{ $item['name'] }}

                                </a>
                            @endif

                        </h5>

                        <span class="cart-product-info">

                            <span class="cart-product-qty">

                                {{ Auth::guard('web')->check() ? $item->quantity : $item['quantity'] }}

                            </span>

                            {{-- ×
                            ₹{{ number_format(Auth::guard('web')->check() ? $item->unit_price : $item['unit_price'], 2) }} --}}

                        </span>

                    </div>

                    <figure class="product__image-container">

                        @if (Auth::guard('web')->check())
                            <a href="{{ route('products.details', ['category'=> $item->product->category->slug,'uuid'=>$item->product->slug]) }}" class="product-img">

                                <img src="{{ \App\Helper::fileUrl($item->product->image) }}"
                                    alt="{{ $item->product->name }}">

                            </a>
                        @else
                            <a href="#" class="product-img">

                                <img src="{{ \App\Helper::fileUrl($item['image']) }}" alt="{{ $item['name'] }}">

                            </a>
                        @endif

                    </figure>

                    <a href="{{ route('cart.destroy', is_array($item) ? $item['product_id'] : $item->id) }}"
                        class="remove-btn">

                        <i class="fal fa-times"></i>

                    </a>
                </div>
            @endforeach

        </div>

        {{-- <div class="cart-total mb-15">

            <span>Total</span>

            <span class="cart-total-price">

                ₹{{ number_format($cartTotal, 2) }}

            </span>

        </div> --}}

        <div class="cart-action">

            <a href="{{ route('cart.index') }}" class="btn btn-outline-primary-2">

                <span>
                    Checkout Page
                </span>

                <i class="fal fa-long-arrow-right"></i>

            </a>

        </div>
    @else
        <div class="cart-login-box text-center">

            <div class="login-icon">

                <i class="fal fa-shopping-cart"></i>

            </div>

            <h4>

                Your Cart Is Empty

            </h4>

            <p>

                Add products to your cart and continue shopping.

            </p>

            @guest('web')
                <a href="{{ route('auth.login.index', [
                    'redirect' => url()->current(),
                ]) }}"
                    class="btn-login-cart">
                    Login Now
                </a>
            @endguest

        </div>

    @endif

</div>
