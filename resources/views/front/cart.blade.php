@extends('front.layout.master')
@section('title', __('Cart') . ' | ' . env('APP_NAME'))

@section('css')
    <style>
        .cart-page {
            max-width: 900px;
            margin: 60px auto;
            padding: 0 20px 60px;
        }

        .cart-page h1 {
            font-size: 26px;
            font-weight: 700;
            color: #222;
            margin-bottom: 30px;
        }

        .cart-empty {
            text-align: center;
            padding: 80px 20px;
            color: #888;
        }

        .cart-empty i {
            font-size: 60px;
            color: #ddd;
            margin-bottom: 20px;
        }

        .cart-empty p {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .cart-empty a {
            display: inline-block;
            background: #27ae60;
            color: #fff;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .cart-empty a:hover {
            background: #219150;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 24px;
        }

        .cart-table th {
            background: #f5f5f5;
            padding: 14px 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #555;
            text-transform: uppercase;
        }

        .cart-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        .cart-table tr:last-child td {
            border-bottom: none;
        }

        .cart-item-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
        }

        .cart-item-name {
            font-size: 15px;
            font-weight: 600;
            color: #222;
        }

        .qty-control {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .qty-control button {
            background: #f0f0f0;
            border: none;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 700;
            color: #333;
            transition: background 0.2s;
        }

        .qty-control button:hover {
            background: #e0e0e0;
        }

        .qty-control span {
            font-size: 15px;
            font-weight: 600;
            min-width: 24px;
            text-align: center;
        }

        .remove-btn {
            background: none;
            border: none;
            color: #e74c3c;
            cursor: pointer;
            font-size: 18px;
            transition: color 0.2s;
        }

        .remove-btn:hover {
            color: #c0392b;
        }

        .cart-summary {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 24px;
            text-align: right;
        }

        .cart-summary .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: 700;
            color: #222;
            margin-bottom: 20px;
        }

        .checkout-btn {
            background: #27ae60;
            color: #fff;
            border: none;
            padding: 14px 40px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background 0.2s;
        }

        .checkout-btn:hover {
            background: #219150;
        }
    </style>
@endsection

@section('content')
    <div class="cart-page">
        <h1><i class="fa-solid fa-cart-shopping" style="color:#27ae60;margin-right:10px;"></i>{{ __('My Cart') }}</h1>

        <div id="cart-container">
            {{-- Rendered by JavaScript from localStorage --}}
        </div>

        <div id="cart-empty" class="cart-empty" style="display:none;">
            <i class="fa-solid fa-cart-shopping"></i>
            <p>{{ __('Your cart is empty') }}</p>
            <a href="{{ route('front.index') }}">{{ __('Continue Shopping') }}</a>
        </div>
    </div>
@endsection

@section('js')
    <script>
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        const container = document.getElementById('cart-container');
        const emptyMsg = document.getElementById('cart-empty');

        function renderCart() {
            const cartData = JSON.parse(localStorage.getItem('cart') || '[]');

            if (cartData.length === 0) {
                container.innerHTML = '';
                emptyMsg.style.display = 'block';
                return;
            }

            emptyMsg.style.display = 'none';

            let total = 0;
            let rows = '';

            cartData.forEach((item, index) => {
                const itemTotal = item.price * item.qty;
                total += itemTotal;
                const stockHint = (typeof item.stock === 'number')
                    ? `<div style="font-size:11px;color:#888;margin-top:2px;">{{ __('website.max_available', ['count' => '__N__']) }}</div>`.replace('__N__', item.stock)
                    : '';
                let variantTxt = '';
                if (item.color || item.size) {
                    const parts = [];
                    if (item.color && item.color.name) {
                        parts.push(`<span style="display:inline-flex;align-items:center;gap:4px;"><span style="display:inline-block;width:10px;height:10px;border-radius:50%;border:1px solid #ccc;background:${item.color.value || '#ccc'};"></span>${item.color.name}</span>`);
                    }
                    if (item.size) {
                        parts.push(`<span><i class="fa-solid fa-ruler" style="font-size:10px;"></i> ${item.size}</span>`);
                    }
                    variantTxt = `<div style="font-size:12px;color:#666;margin-top:4px;display:flex;gap:10px;">${parts.join('')}</div>`;
                }
                rows += `
                <tr>
                    <td><img src="${item.image}" class="cart-item-img" onerror="this.src='{{ asset('assets/img/Rectangle 2.png') }}'"></td>
                    <td>
                        <div class="cart-item-name">${item.name}</div>
                        ${variantTxt}
                    </td>
                    <td>$${item.price.toFixed(2)}</td>
                    <td>
                        <div class="qty-control">
                            <button onclick="changeQty(${index}, -1)">-</button>
                            <span>${item.qty}</span>
                            <button onclick="changeQty(${index}, 1)">+</button>
                        </div>
                        ${stockHint}
                    </td>
                    <td>$${itemTotal.toFixed(2)}</td>
                    <td><button class="remove-btn" onclick="removeItem(${index})"><i class="fa-solid fa-trash"></i></button></td>
                </tr>`;
            });

            container.innerHTML = `
            <table class="cart-table">
                <thead>
                    <tr>
                        <th></th>
                        <th>{{ __('Product') }}</th>
                        <th>{{ __('Price') }}</th>
                        <th>{{ __('Qty') }}</th>
                        <th>{{ __('Total') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
            <div class="cart-summary">
                <div class="total-row">
                    <span>{{ __('Total') }}:</span>
                    <span>$${total.toFixed(2)}</span>
                </div>
                <button class="checkout-btn" onclick="goToCheckout()">
                    {{ __('Proceed to Checkout') }}
                </button>
            </div>`;
        }

        function changeQty(index, delta) {
            const cartData = JSON.parse(localStorage.getItem('cart') || '[]');
            const item = cartData[index];
            let nextQty = item.qty + delta;
            if (nextQty < 1) nextQty = 1;
            if (typeof item.stock === 'number' && nextQty > item.stock) {
                alert('{{ __('website.max_available', ['count' => '__N__']) }}'.replace('__N__', item.stock));
                nextQty = item.stock;
            }
            item.qty = nextQty;
            localStorage.setItem('cart', JSON.stringify(cartData));
            renderCart();
        }

        function removeItem(index) {
            const cartData = JSON.parse(localStorage.getItem('cart') || '[]');
            cartData.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cartData));
            renderCart();
        }

        renderCart();

        function goToCheckout() {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            if (!cart.length) {
                alert('{{ __('Your cart is empty.') }}');
                return;
            }
            @auth
            window.location.href = '{{ route('front.checkout') }}';
        @else
            window.location.href = '{{ route('login') }}';
        @endauth
        }
    </script>
@endsection
