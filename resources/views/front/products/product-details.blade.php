@extends('front.layout.master')

@section('title', $product->trans_name . ' | ' . env('APP_NAME'))

@section('css')
    <style>
        .pdp-wrap {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 24px 60px;
        }

        .pdp-grid {
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            gap: 48px;
            align-items: start;
        }

        @media (max-width: 880px) {
            .pdp-grid { grid-template-columns: 1fr; gap: 28px; }
        }

        .pdp-gallery {
            background: #fafafa;
            border-radius: 18px;
            padding: 28px;
            text-align: center;
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.06);
        }

        .pdp-gallery img {
            width: 100%;
            max-height: 520px;
            object-fit: contain;
        }

        .pdp-info h1 {
            font-size: 32px;
            color: #1a1a1a;
            font-weight: 800;
            margin: 0 0 10px;
            line-height: 1.2;
        }

        .pdp-type {
            display: inline-block;
            background: #e8f8ef;
            color: #19853f;
            font-size: 13px;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 20px;
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .pdp-rating {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #f1c40f;
            margin-bottom: 18px;
            font-size: 15px;
        }

        .pdp-rating .reviews-count {
            color: #666;
            margin-inline-start: 8px;
            font-size: 14px;
        }

        .pdp-price {
            display: flex;
            align-items: baseline;
            gap: 14px;
            margin-bottom: 18px;
        }

        .pdp-price .current {
            font-size: 34px;
            color: #19853f;
            font-weight: 800;
        }

        .pdp-price .old {
            font-size: 20px;
            color: #aaa;
            text-decoration: line-through;
        }

        .pdp-stock {
            font-size: 14px;
            margin-bottom: 22px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 8px;
        }

        .pdp-stock.ok {
            background: #e8f8ef;
            color: #19853f;
        }

        .pdp-stock.low {
            background: #fff4e1;
            color: #b87800;
        }

        .pdp-stock.out {
            background: #fdecea;
            color: #c0392b;
        }

        .pdp-desc {
            color: #555;
            line-height: 1.7;
            margin-bottom: 26px;
            font-size: 15px;
        }

        /* Option groups */
        .opt-group {
            margin-bottom: 22px;
        }

        .opt-group h4 {
            font-size: 13px;
            font-weight: 700;
            color: #444;
            margin: 0 0 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            justify-content: space-between;
        }

        .opt-group h4 .selected-val {
            color: #19853f;
            font-weight: 700;
            text-transform: none;
            letter-spacing: 0;
        }

        .color-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .color-opt {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 3px solid #e5e5e5;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            padding: 0;
            outline: none;
        }

        .color-opt:hover {
            transform: scale(1.08);
            border-color: #19853f;
        }

        .color-opt.active {
            border-color: #19853f;
            box-shadow: 0 0 0 3px rgba(25, 133, 63, 0.25);
        }

        .color-opt.active::after {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.5);
            font-size: 14px;
        }

        .size-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .size-opt {
            min-width: 52px;
            padding: 10px 18px;
            border-radius: 10px;
            border: 2px solid #e5e5e5;
            background: #fff;
            font-weight: 700;
            color: #444;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .size-opt:hover {
            border-color: #19853f;
            color: #19853f;
        }

        .size-opt.active {
            background: #19853f;
            color: #fff;
            border-color: #19853f;
            box-shadow: 0 4px 10px rgba(25, 133, 63, 0.3);
        }

        /* Quantity stepper */
        .qty-row {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 22px;
        }

        .qty-stepper {
            display: inline-flex;
            border: 2px solid #e5e5e5;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
        }

        .qty-stepper button {
            background: #fff;
            border: none;
            width: 48px;
            height: 48px;
            font-size: 20px;
            font-weight: 700;
            color: #19853f;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .qty-stepper button:hover {
            background: #e8f8ef;
        }

        .qty-stepper button:disabled {
            color: #ccc;
            cursor: not-allowed;
        }

        .qty-stepper input {
            width: 70px;
            height: 48px;
            border: none;
            text-align: center;
            font-size: 18px;
            font-weight: 700;
            color: #222;
            -moz-appearance: textfield;
            outline: none;
        }

        .qty-stepper input::-webkit-outer-spin-button,
        .qty-stepper input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .qty-max-hint {
            color: #888;
            font-size: 13px;
        }

        /* Action buttons */
        .pdp-actions {
            display: flex;
            gap: 12px;
            margin-top: 8px;
            flex-wrap: wrap;
        }

        .pdp-add-btn {
            flex: 1;
            min-width: 200px;
            background: linear-gradient(135deg, #19853f, #1faa50);
            color: #fff;
            border: none;
            padding: 18px 28px;
            border-radius: 12px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 8px 20px rgba(25, 133, 63, 0.3);
            transition: all 0.2s ease;
        }

        .pdp-add-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(25, 133, 63, 0.4);
            filter: brightness(1.05);
        }

        .pdp-add-btn:disabled {
            background: #bbb;
            cursor: not-allowed;
            box-shadow: none;
        }

        .pdp-fav {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            border: 2px solid #e5e5e5;
            background: #fff;
            color: #666;
            cursor: pointer;
            font-size: 20px;
            transition: all 0.2s ease;
        }

        .pdp-fav:hover, .pdp-fav.liked {
            border-color: #e74c3c;
            color: #e74c3c;
        }

        .pdp-error {
            color: #c0392b;
            background: #fdecea;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 12px;
            font-size: 14px;
            display: none;
        }

        .pdp-related {
            margin-top: 60px;
        }
        .pdp-related h2 {
            text-align: center;
            margin-bottom: 26px;
            color: #1a1a1a;
        }
        .pdp-related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }
    </style>
@endsection

@section('content')
    @php
        $stock     = (int) ($product->stock ?? 0);
        $colors    = is_array($product->colors) ? $product->colors : [];
        $sizes     = is_array($product->sizes)  ? $product->sizes  : [];
        $hasColors = count($colors) > 0;
        $hasSizes  = count($sizes)  > 0;
        $price     = $product->sale_price ?? $product->price;
    @endphp

    <main class="pdp-wrap">
        <div class="pdp-grid">

            <div class="pdp-gallery">
                <img src="{{ $product->image_url }}" alt="{{ $product->trans_name }}" id="pdp-main-image">
            </div>

            <div class="pdp-info">
                <span class="pdp-type">{{ $product->type?->trans_name }}</span>
                <h1>{{ $product->trans_name }}</h1>

                <div class="pdp-rating">
                    @php $avg = $product->reviews->avg('review') ?? 0; @endphp
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="fa-{{ $i <= round($avg) ? 'solid' : 'regular' }} fa-star"></i>
                    @endfor
                    <span class="reviews-count">{{ number_format($avg, 1) }} ({{ $product->reviews->count() }} {{ __('Reviews') }})</span>
                </div>

                <div class="pdp-price">
                    @if ($product->sale_price)
                        <span class="current">${{ $product->sale_price }}</span>
                        <span class="old">${{ $product->price }}</span>
                    @else
                        <span class="current">${{ $product->price }}</span>
                    @endif
                </div>

                @if ($stock <= 0)
                    <div class="pdp-stock out"><i class="fa-solid fa-circle-xmark"></i> {{ __('website.out_of_stock') }}</div>
                @elseif ($stock < 5)
                    <div class="pdp-stock low"><i class="fa-solid fa-triangle-exclamation"></i> {{ __('website.only_left', ['count' => $stock]) }}</div>
                @else
                    <div class="pdp-stock ok"><i class="fa-solid fa-circle-check"></i> {{ __('website.in_stock', ['count' => $stock]) }}</div>
                @endif

                <p class="pdp-desc">{{ $product->trans_description }}</p>

                @if ($hasColors)
                    <div class="opt-group">
                        <h4>
                            <span>{{ __('website.color') }} <span style="color:#e74c3c;">*</span></span>
                            <span class="selected-val" id="color-name-label">{{ __('website.choose_one') }}</span>
                        </h4>
                        <div class="color-row" id="pdp-colors">
                            @foreach ($colors as $c)
                                <button type="button" class="color-opt"
                                    style="background: {{ $c['value'] ?? '#000' }};"
                                    data-value="{{ $c['value'] ?? '' }}"
                                    data-name="{{ $c['name'] ?? ($c['value'] ?? '') }}"
                                    title="{{ $c['name'] ?? '' }}"></button>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($hasSizes)
                    <div class="opt-group">
                        <h4>
                            <span>{{ __('website.size') }} <span style="color:#e74c3c;">*</span></span>
                            <span class="selected-val" id="size-name-label">{{ __('website.choose_one') }}</span>
                        </h4>
                        <div class="size-row" id="pdp-sizes">
                            @foreach ($sizes as $s)
                                <button type="button" class="size-opt" data-value="{{ $s }}">{{ $s }}</button>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($stock > 0)
                    <div class="opt-group">
                        <h4><span>{{ __('website.quantity') }}</span></h4>
                        <div class="qty-row">
                            <div class="qty-stepper">
                                <button type="button" id="qty-minus">&minus;</button>
                                <input type="number" id="qty-input" value="1" min="1" max="{{ $stock }}">
                                <button type="button" id="qty-plus">+</button>
                            </div>
                            <span class="qty-max-hint">{{ __('website.max_available', ['count' => $stock]) }}</span>
                        </div>
                    </div>
                @endif

                <div class="pdp-error" id="pdp-error"></div>

                <div class="pdp-actions">
                    @if (!auth()->check() || auth()->user()->role !== 'admin')
                        <button type="button" class="pdp-add-btn" id="pdp-add-btn" {{ $stock <= 0 ? 'disabled' : '' }}>
                            <i class="fa-solid fa-cart-plus"></i>
                            {{ $stock <= 0 ? __('website.out_of_stock') : __('website.add_to_cart') }}
                        </button>
                        <button type="button" class="pdp-fav" id="fav-{{ $product->id }}"
                            onclick="toggleFavorite({{ $product->id }}, '{{ addslashes($product->trans_name) }}', '{{ $product->image_url }}', {{ $price }})">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        @if (count($related) > 0)
            <section class="pdp-related">
                <h2>{{ __('website.related') }}</h2>
                <div class="pdp-related-grid">
                    @foreach ($related as $item)
                        @include('front.products.box', ['product' => $item])
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <script>
        (function () {
            const product = {
                id: {{ $product->id }},
                name: @json($product->trans_name),
                image: @json($product->image_url),
                price: {{ $price }},
                stock: {{ $stock }},
                hasColors: {{ $hasColors ? 'true' : 'false' }},
                hasSizes:  {{ $hasSizes  ? 'true' : 'false' }},
            };

            let chosenColor = null;
            let chosenSize  = null;

            const errBox = document.getElementById('pdp-error');
            function showError(msg) {
                errBox.textContent = msg;
                errBox.style.display = 'block';
                setTimeout(() => { errBox.style.display = 'none'; }, 3500);
            }

            /* Color selection */
            const colorRow = document.getElementById('pdp-colors');
            if (colorRow) {
                colorRow.addEventListener('click', (e) => {
                    const btn = e.target.closest('.color-opt');
                    if (!btn) return;
                    colorRow.querySelectorAll('.color-opt').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    chosenColor = { name: btn.dataset.name, value: btn.dataset.value };
                    document.getElementById('color-name-label').textContent = chosenColor.name;
                });
            }

            /* Size selection */
            const sizeRow = document.getElementById('pdp-sizes');
            if (sizeRow) {
                sizeRow.addEventListener('click', (e) => {
                    const btn = e.target.closest('.size-opt');
                    if (!btn) return;
                    sizeRow.querySelectorAll('.size-opt').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    chosenSize = btn.dataset.value;
                    document.getElementById('size-name-label').textContent = chosenSize;
                });
            }

            /* Quantity stepper */
            const qtyInput = document.getElementById('qty-input');
            const qtyMinus = document.getElementById('qty-minus');
            const qtyPlus  = document.getElementById('qty-plus');

            function clampQty() {
                let v = parseInt(qtyInput.value || '1', 10);
                if (isNaN(v) || v < 1) v = 1;
                if (v > product.stock) v = product.stock;
                qtyInput.value = v;
                qtyMinus.disabled = (v <= 1);
                qtyPlus.disabled  = (v >= product.stock);
            }

            if (qtyInput) {
                qtyMinus.addEventListener('click', () => { qtyInput.value = parseInt(qtyInput.value, 10) - 1; clampQty(); });
                qtyPlus .addEventListener('click', () => { qtyInput.value = parseInt(qtyInput.value, 10) + 1; clampQty(); });
                qtyInput.addEventListener('input', clampQty);
                clampQty();
            }

            /* Add to cart */
            const addBtn = document.getElementById('pdp-add-btn');
            if (addBtn) {
                addBtn.addEventListener('click', () => {
                    if (product.stock <= 0) {
                        showError(@json(__('website.out_of_stock')));
                        return;
                    }
                    if (product.hasColors && !chosenColor) {
                        showError(@json(__('website.please_choose_color')));
                        return;
                    }
                    if (product.hasSizes && !chosenSize) {
                        showError(@json(__('website.please_choose_size')));
                        return;
                    }
                    const qty = parseInt(qtyInput.value || '1', 10);
                    if (qty < 1 || qty > product.stock) {
                        showError(@json(__('website.invalid_quantity')));
                        return;
                    }
                    addToCart(
                        product.id,
                        product.name,
                        product.image,
                        product.price,
                        product.stock,
                        chosenColor,
                        chosenSize,
                        qty
                    );
                });
            }
        })();
    </script>
@endsection
