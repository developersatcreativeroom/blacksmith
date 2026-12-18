@php
 use Illuminate\Support\Facades\Auth;

    $userId = Auth::guard('web')->id();
    $cartItems=\App\Models\Cart::where('user_id',$userId)->get();
@endphp
<div class="cart-menu-right cart-style-1 white-bg">

    <div class="close-icon float-right">
        <a href="javascript:void(0);">
            <i class="fal fa-times"></i>
        </a>
    </div>

    @auth('web')

        {{-- Your Cart Items Here --}}

        <div class="dropdown-cart-products">

            @forelse($cartItems as $item)

                <div class="product">

                    <div class="product__cart-details">

                        <h5 class="product-title">

                            <a href="{{ route('products.details', $item->product->uuid) }}">
                                {{ $item->product->name }}
                            </a>

                        </h5>

                        <span class="cart-product-info">

                            <span class="cart-product-qty">
                                {{ $item->quantity }}
                            </span>

                            {{-- × ₹{{ number_format($item->unit_price, 2) }} --}}

                        </span>

                    </div>

                    <figure class="product__image-container">

                        <a
                            href="{{ route('products.details', $item->product->uuid) }}"
                            class="product-img">

                            <img
                                src="{{ url('public/' . $item->product->image) }}"
                                alt="{{ $item->product->name }}">

                        </a>

                    </figure>

                    <a
                        href="#"
                        class="remove-btn">

                        <i class="fal fa-times"></i>

                    </a>

                </div>

            @empty

                <div class="text-center py-4">

                    <h5>Your cart is empty</h5>

                </div>

            @endforelse

        </div>

            {{-- <div class="cart-total mb-15">

            <span>Total</span>

        <span class="cart-total-price">
                ₹{{ number_format($cartItems->sum('total_price'), 2) }}
            </span> 

        </div>--}}

        <div class="cart-action">

            <a
                href="{{ route('cart.index') }}"
                class="btn btn-outline-primary-2">

                <span>View Cart</span>

                <i class="fal fa-long-arrow-right"></i>

            </a>

        </div>

    @else

        <div class="cart-login-box text-center">

            <div class="login-icon">

                <i class="fal fa-user-lock"></i>

            </div>

            <h4>Please Login</h4>

            <p>
                Login to view your cart items and continue shopping.
            </p>

            <a
                href="{{ route('auth.login.index') }}"
                class="btn-login-cart">

                Login Now

            </a>

        </div>

    @endauth

</div>

