@php
    $cardStock = (int) ($product->stock ?? 0);
    $hasVariants = (!empty($product->colors) && count($product->colors) > 0)
        || (!empty($product->sizes) && count($product->sizes) > 0);
    $finalPrice = $product->sale_price ?? $product->price;
@endphp
<div class="product-card">
    <div class="product-card-img-wrap">
        <img src="{{ $product->image_url }}" alt="{{ $product->trans_name }}">
        @if ($cardStock <= 0)
            <span class="product-badge-stock">{{ __('website.out_of_stock') }}</span>
        @elseif ($product->sale_price)
            <span class="product-badge-sale">{{ __('website.sale') }}</span>
        @endif
    </div>
    <div class="product-info">
        <div class="product-title">
            <h3>{{ $product->trans_name }}</h3>
        </div>

        <div class="price">
            @if ($product->sale_price)
                <span class="current-price">{{ $product->sale_price }}$</span>
                <del class="old-price">{{ $product->price }} $</del>
            @else
                <span class="current-price">{{ $product->price }}$</span>
            @endif
        </div>

        <div class="review">
            <i class="bx bxs-star"></i> ({{ $product->reviews->count() }} {{ __('Reviews') }})
            @if ($cardStock > 0)
                <span style="margin-inline-start:10px;color:#19853f;font-weight:600;">
                    <i class="fa-solid fa-box"></i> {{ $cardStock }}
                </span>
            @endif
        </div>

        <div class="card-actions">
            @if (!auth()->check() || auth()->user()->role !== 'admin')
                @if ($hasVariants)
                    <a class="add-to-cart" href="{{ route('front.product', $product->id) }}">
                        <i class="fa-solid fa-sliders"></i> {{ __('website.choose_options') }}
                    </a>
                @elseif ($cardStock <= 0)
                    <button class="add-to-cart" disabled>
                        {{ __('website.out_of_stock') }}
                    </button>
                @else
                    <button class="add-to-cart"
                        onclick="addToCart({{ $product->id }}, '{{ addslashes($product->trans_name) }}', '{{ $product->image_url }}', {{ $finalPrice }}, {{ $cardStock }}, null, null)">
                        <i class="fa-solid fa-cart-plus"></i> {{ __('website.add_to_cart') }}
                    </button>
                @endif
                <button class="fav-btn" id="fav-{{ $product->id }}"
                    onclick="toggleFavorite({{ $product->id }}, '{{ addslashes($product->trans_name) }}', '{{ $product->image_url }}', {{ $finalPrice }})">
                    <i class="fa-regular fa-heart"></i>
                </button>
            @endif
            <a class="view-details" href="{{ route('front.product', $product->id) }}">
                {{ __('website.view_details') }}
            </a>
        </div>
    </div>
</div>
