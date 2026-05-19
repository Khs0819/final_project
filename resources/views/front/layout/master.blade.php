<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', env('APP_NAME'))</title>
    <link rel="stylesheet" href="{{ asset('assets/css/Home.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/productPage.css') }}" />
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    @if (app()->getLocale() == 'ar')
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&display=swap');


            body {
                font-family: "Tajawal", sans-serif;
                direction: rtl;
                text-align: right;

            }
        </style>
    @endif
    <style>
        a.disabled {
            pointer-events: none;
            cursor: default;
        }

        .products {
            padding: 30px 20px;
            text-align: center;
        }

        .products .section-title {
            display: block;
            font-size: 14px;
            color: #27ae60;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .products h2.section-title {
            font-size: 24px;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .products p {
            font-size: 14px;
            color: #555;
            margin-bottom: 20px;
        }

        .products-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
        }

        .product-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            width: 290px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            position: relative;
            text-align: left;
            border: 1px solid #f1f1f1;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(25, 133, 63, 0.16);
            border-color: #c8ecd5;
        }

        .product-card-img-wrap {
            position: relative;
            overflow: hidden;
            background: #f9f9f9;
        }

        .product-card img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            display: block;
            object-position: top;
            transition: transform 0.6s ease;
        }

        .product-card:hover img {
            transform: scale(1.06);
        }

        .product-badge-stock {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(231, 76, 60, 0.95);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .product-badge-sale {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #19853f;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        [dir="rtl"] .product-badge-stock,
        [dir="rtl"] .product-badge-sale {
            left: auto;
            right: 12px;
        }

        .product-info {
            padding: 16px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .product-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .product-title h3 {
            font-size: 16px;
            margin: 0;
            color: #222;
            font-weight: 700;
            line-height: 1.3;
        }

        .fav-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.2rem;
            color: #666;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .fav-btn:hover {
            color: red;
            transform: scale(1.2);
        }

        .fav-btn.liked {
            color: red;
        }

        .price {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .current-price {
            font-size: 15px;
            font-weight: 700;
            color: #27ae60;
        }

        .old-price {
            font-size: 13px;
            color: #999;
            text-decoration: line-through;
        }

        .review {
            display: flex;
            align-items: center;
            font-size: 12px;
            color: #555;
            margin-bottom: 8px;
        }

        .review i {
            color: gold;
            margin-right: 4px;
        }

        .card-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            align-items: center;
        }

        .card-actions a,
        .card-actions button {
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }

        .add-to-cart {
            flex: 1;
            min-height: 46px;
            background: linear-gradient(135deg, #19853f, #1faa50);
            color: #fff;
            font-size: 15px;
            box-shadow: 0 4px 12px rgba(25, 133, 63, 0.25);
        }

        .add-to-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(25, 133, 63, 0.35);
            filter: brightness(1.05);
        }

        .add-to-cart:disabled {
            background: #aaa;
            cursor: not-allowed;
            box-shadow: none;
            transform: none;
        }

        .view-details {
            background: #f5f5f5;
            color: #333;
            min-height: 46px;
            padding: 12px 16px;
            font-size: 14px;
            border: 1px solid #e8e8e8;
        }

        .view-details:hover {
            background: #ebebeb;
            color: #19853f;
            border-color: #19853f;
        }

        @media (max-width: 768px) {
            .product-card {
                width: 45%;
            }
        }

        @media (max-width: 480px) {
            .product-card {
                width: 100%;
            }
        }

        .product-image img {
            width: 400px;
            border-radius: 10px;
            height: 100%;
            object-fit: cover;
            display: block;
            object-position: top;
        }

        .social-share .social-icon i {
            font-size: 20px;
            color: #555;
            transition: transform 0.2s, color 0.2s;
        }

        .social-share .social-icon i:hover {
            color: #27ae60;
            transform: scale(1.2);
        }

        .testimonials {
            padding: 50px 20px;
            background: #f9f9f9;
        }

        .testimonials .section-title {
            display: block;
            text-align: center;
            font-size: 16px;
            color: #777;
            margin-bottom: 8px;
        }

        .testimonials h2 {
            text-align: center;
            color: #222;
            color: green;
            margin-bottom: 12px;
        }

        .testimonials p {
            text-align: center;
            color: #555;
            max-width: 700px;
            margin: 0 auto 30px;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            justify-items: center;
        }

        .blog-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
            width: 100%;
            max-width: 320px;
        }

        .blog-card:hover {
            transform: translateY(-5px);
        }

        .blog-image {
            position: relative;
        }

        .blog-image img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
        }

        .blog-date {
            position: absolute;
            bottom: 8px;
            left: 8px;
            background: rgba(0, 0, 0, 0.6);
            color: #fff;
            padding: 4px 8px;
            font-size: 12px;
            border-radius: 6px;
        }

        .blog-content {
            padding: 15px 20px 20px;
        }

        .blog-content h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #222;
        }

        .blog-content p {
            font-size: 14px;
            color: #555;
            margin-bottom: 12px;
        }

        .blog-btn {
            display: inline-block;
            font-size: 14px;
            color: #27ae60;
            text-decoration: none;
            font-weight: 500;
        }

        .blog-btn i {
            margin-left: 4px;
        }

        .sec-title {
            display: block;
            font-size: 14px;
            color: #27ae60;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            text-align: center;
            border-bottom: 2px solid #27ae60;
            padding-bottom: 5px;
            transition: all 0.3s ease;
        }

        .sec-title:hover {
            color: #2ecc71;
            border-color: #2ecc71;
        }

        #search-icon {
            font-size: 20px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        #search-icon:hover {
            color: #27ae60;
        }

        .search-box {
            position: absolute;
            top: 100px;
            left: 0;
            width: 100%;
            background: #fff;
            padding: 15px 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            display: none;
            z-index: 1000;
        }

        .search-box input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }

        .search-box.active {
            display: block;
        }

        /* ── Main Nav Links ── */
        .main-nav {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .main-nav a {
            font-size: 14px;
            font-weight: 500;
            color: #333;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 8px;
            border-bottom: 2px solid transparent;
            transition: color 0.2s, background 0.2s;
            white-space: nowrap;
        }

        .main-nav a:hover,
        .main-nav a.active {
            color: #27ae60;
            background: #f0faf4;
        }

        /* ── Categories Dropdown ── */
        .nav-dropdown {
            position: relative;
            cursor: pointer;
        }

        .nav-dropdown>span {
            font-size: 14px;
            font-weight: 500;
            color: #333;
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 7px 12px;
            border-radius: 8px;
            user-select: none;
            transition: color 0.2s, background 0.2s;
        }

        .nav-dropdown:hover>span {
            color: #27ae60;
            background: #f0faf4;
        }

        .nav-dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            min-width: 180px;
            z-index: 999;
            padding: 6px 0;
            border: 1px solid #f0f0f0;
        }

        .nav-dropdown:hover .nav-dropdown-menu {
            display: block;
        }

        .nav-dropdown-menu a {
            display: block;
            padding: 10px 18px;
            font-size: 14px;
            color: #333;
            text-decoration: none;
            border-radius: 0;
            transition: background 0.15s, color 0.15s;
        }

        .nav-dropdown-menu a:hover {
            background: #f4fdf7;
            color: #27ae60;
        }

        /* ── Nav Right Group ── */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: auto;
        }

        .icon-list {
            margin-left: 0 !important;
        }

        /* ── User Avatar Dropdown ── */
        .user-dropdown {
            position: relative;
        }

        .user-avatar-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            padding: 5px 12px 5px 5px;
            border-radius: 30px;
            border: 1px solid #e0e0e0;
            background: #f9f9f9;
            transition: border-color 0.2s, background 0.2s;
        }

        .user-avatar-btn:hover {
            border-color: #27ae60;
            background: #f0faf4;
        }

        .avatar-circle {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 14px;
            flex-shrink: 0;
        }

        .user-display-name {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            max-width: 110px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 2px);
            right: 0;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            min-width: 190px;
            z-index: 999;
            padding: 8px 0;
            border: 1px solid #f0f0f0;
        }

        .user-dropdown:hover .user-dropdown-menu {
            display: block;
        }

        .user-dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 18px;
            font-size: 14px;
            color: #333;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }

        .user-dropdown-menu a:hover {
            background: #f4fdf7;
            color: #27ae60;
        }

        .user-dropdown-menu hr {
            margin: 4px 12px;
            border: none;
            border-top: 1px solid #f0f0f0;
        }

        .user-dropdown-menu .logout-link {
            color: #e74c3c;
        }

        .user-dropdown-menu .logout-link:hover {
            background: #fff5f5;
            color: #c0392b;
        }
    </style>


    @yield('css')
</head>

<body>
    <!-- Top Bar -->
    <div class="contact-bar">
        <span><i class="fa-solid fa-phone"></i> +1 (408) 555-0120</span>
        <span><i class="fa-solid fa-envelope"></i> ckcmt12@gmail.com</span>
        @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
            @if ($localeCode != app()->getLocale())
                <li>
                    <a rel="alternate" style="color: #fff" hreflang="{{ $localeCode }}"
                        href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                        <img width="30" src="{{ asset('flags/' . $properties['flag']) }}" alt="">
                    </a>
                </li>
            @endif
        @endforeach
    </div>

    <header>
        <div class="nav-wrapper">
            {{-- Logo --}}
            <div class="logo">
                <a href="{{ route('front.index') }}">
                    <img src="{{ asset('assets/img/Rectangle 2.png') }}" alt="Gaza Store" />
                </a>
            </div>

            {{-- Main Nav Links --}}
            <nav class="main-nav">
                <a href="{{ route('front.index') }}" class="{{ request()->routeIs('front.index') ? 'active' : '' }}">
                    {{ __('website.nav.home') }}
                </a>
                <a href="{{ route('front.products') }}"
                    class="{{ request()->routeIs('front.products') ? 'active' : '' }}">
                    {{ __('website.nav.products') }}
                </a>
                <a href="{{ route('front.blogs') }}"
                    class="{{ request()->routeIs('front.blogs', 'front.blog') ? 'active' : '' }}">
                    {{ __('website.nav.blogs') }}
                </a>
                <div class="nav-dropdown">
                    <span>
                        {{ __('website.nav.categories') }}
                        <i class="fa-solid fa-chevron-down" style="font-size:11px;"></i>
                    </span>
                    <div class="nav-dropdown-menu">
                        @foreach (\App\Models\Type::all() as $navType)
                            <a href="{{ route('front.type', $navType) }}">{{ $navType->trans_name }}</a>
                        @endforeach
                    </div>
                </div>
            </nav>

            {{-- Right Side: Icons + Auth --}}
            <div class="nav-right">
                <ul class="icon-list">
                    <li class="search-wrapper">
                        <i class="fa-solid fa-search" id="search-icon"></i>
                        <div class="search-box">
                            <form action="{{ route('front.search') }}" method="GET">
                                <input type="search" name="q" placeholder="Search Here ..." />
                            </form>
                        </div>
                    </li>
                    {{-- Hide cart & favorites for admin --}}
                    @if (!auth()->check() || auth()->user()->role !== 'admin')
                        <li><a href="{{ route('front.favorites') }}"><i class="fa-regular fa-heart"></i></a></li>
                        <li><a href="{{ route('front.cart') }}"><i class="fa-solid fa-cart-shopping"></i></a></li>
                    @endif
                </ul>

                <div class="auth-buttons">
                    @if (auth()->check())
                        {{-- Logged-in user avatar with dropdown --}}
                        <div class="user-dropdown">
                            <div class="user-avatar-btn">
                                <div class="avatar-circle">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <span class="user-display-name">{{ auth()->user()->name }}</span>
                                <i class="fa-solid fa-chevron-down" style="font-size:10px;color:#888;"></i>
                            </div>
                            <div class="user-dropdown-menu">
                                @if (auth()->user()->role === 'admin')
                                    <a href="{{ route('dashboard') }}">
                                        <i class="fa-solid fa-gauge"></i> {{ __('website.nav.dashboard') }}
                                    </a>
                                @else
                                    <a href="{{ route('profile.edit') }}">
                                        <i class="fa-regular fa-user"></i> {{ __('website.nav.profile') }}
                                    </a>
                                    <a href="{{ route('front.my-orders') }}">
                                        <i class="fa-solid fa-box"></i>
                                        {{ app()->getLocale() === 'ar' ? 'طلباتي' : 'My Orders' }}
                                    </a>
                                @endif
                                <hr>
                                <a href="#" class="logout-link"
                                    onclick="event.preventDefault(); document.querySelector('#logout-form').submit()">
                                    <i class="fa-solid fa-right-from-bracket"></i> {{ __('website.nav.logout') }}
                                </a>
                            </div>
                        </div>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                            @csrf
                        </form>
                    @else
                        <a href="{{ route('login') }}"><button
                                class="btn-outline">{{ __('website.nav.login') }}</button></a>
                        <a href="{{ route('register') }}"><button
                                class="btn-fill">{{ __('website.nav.sign up') }}</button></a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    @yield('content')


    <footer>
        <div class="footer-grid">
            <div>
                <img src="{{ asset('assets/img/Rectangle 11.png') }}" alt="Gaza Store"
                    style="height: 32px; margin-bottom: 14px" />
                <p>{{ __('website.footer.copyright') }}</p>
            </div>
            <div>
                <h5>{{ __('website.footer.followUs') }}</h5>
                <a class="footer-link" href="#">{{ __('website.footer.facebook') }}</a>
                <a class="footer-link" href="#">{{ __('website.footer.twitter') }}</a>
                <a class="footer-link" href="#">{{ __('website.footer.instagram') }}</a>
                <a class="footer-link" href="#">{{ __('website.footer.linkedin') }}</a>
            </div>
            <div>
                <h5>{{ __('website.footer.contactUs') }}</h5>
                <a class="footer-link" href="mailto:emailaddress@mail.com">{{ __('website.footer.email') }}</a>
            </div>
            <div>
                <h5>{{ __('website.footer.subscribe') }}</h5>
                <form class="newsletter" onsubmit="event.preventDefault();">
                    <input type="email" placeholder={{ __('website.footer.customerEmail') }} />
                    <button type="submit" style="background-color: #19853F;color: #fff;"><i
                            class="fa-solid fa-angle-right"></i></button>
                </form>
            </div>
        </div>
        <p class="copy-links"><a href="{{ route('front.terms') }}">{{ __('website.footer.terms&conditions') }}</a> |
            <a href="{{ route('front.privacy') }}">{{ __('website.footer.privacyPolicy') }}</a>
        </p>
    </footer>
    <script>
        document.getElementById('search-icon').addEventListener('click', function() {
            const box = document.querySelector('.search-box');
            box.classList.toggle('active');
            if (box.classList.contains('active')) {
                box.querySelector('input').focus();
            }
        });
    </script>
    <script src="{{ asset('assets/js/Home.js') }}"></script>

    <script>
        // ── Cart Functions ──
        // color = {name, value} | null,  size = string | null,  qty defaults to 1
        function addToCart(id, name, image, price, stock, color, size, qty) {
            stock = (typeof stock === 'number' && stock >= 0) ? stock : Infinity;
            qty = (typeof qty === 'number' && qty > 0) ? qty : 1;
            let cart = JSON.parse(localStorage.getItem('cart') || '[]');
            // Match by id + color value + size (variant key)
            const colorKey = color && color.value ? color.value : null;
            const sizeKey  = size || null;
            const existing = cart.find(c => c.id === id
                && (c.color?.value || null) === colorKey
                && (c.size || null) === sizeKey);

            const maxMsg = '{{ __('website.max_available', ['count' => '__N__']) }}'.replace('__N__', stock);
            if (existing) {
                const newQty = existing.qty + qty;
                if (newQty > stock) {
                    showToast(maxMsg, 'heart');
                    existing.qty = stock;
                } else {
                    existing.qty = newQty;
                }
            } else {
                if (qty > stock) {
                    showToast(maxMsg, 'heart');
                    qty = stock;
                }
                if (qty < 1) return;
                cart.push({ id, name, image, price, qty, stock, color: color || null, size: size || null });
            }
            localStorage.setItem('cart', JSON.stringify(cart));
            showToast('{{ __('Added to cart!') }}', 'cart');
        }

        // ── Favorites Functions ──
        function toggleFavorite(id, name, image, price) {
            let favs = JSON.parse(localStorage.getItem('favorites') || '[]');
            const idx = favs.findIndex(f => f.id === id);
            const btn = document.getElementById('fav-' + id);
            if (idx > -1) {
                favs.splice(idx, 1);
                if (btn) {
                    const icon = btn.querySelector('i');
                    icon.className = 'fa-regular fa-heart';
                    icon.style.color = '';
                    btn.classList.remove('liked');
                }
                showToast('{{ __('Removed from favorites') }}', 'heart');
            } else {
                favs.push({
                    id,
                    name,
                    image,
                    price
                });
                if (btn) {
                    const icon = btn.querySelector('i');
                    icon.className = 'fa-solid fa-heart';
                    icon.style.color = '#e74c3c';
                    btn.classList.add('liked');
                }
                showToast('{{ __('Added to favorites!') }}', 'heart');
            }
            localStorage.setItem('favorites', JSON.stringify(favs));
        }

        // ── Mark already-favorited items on page load ──
        document.addEventListener('DOMContentLoaded', function() {
            const favs = JSON.parse(localStorage.getItem('favorites') || '[]');
            favs.forEach(function(item) {
                const btn = document.getElementById('fav-' + item.id);
                if (btn) {
                    const icon = btn.querySelector('i');
                    icon.className = 'fa-solid fa-heart';
                    icon.style.color = '#e74c3c';
                    btn.classList.add('liked');
                }
            });
        });

        // ── Toast Notification ──
        function showToast(msg, type) {
            let toast = document.getElementById('app-toast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'app-toast';
                toast.style.cssText =
                    'position:fixed;bottom:30px;' +
                    (document.documentElement.dir === 'rtl' ? 'left' : 'right') +
                    ':30px;background:#27ae60;color:#fff;padding:14px 26px;border-radius:10px;font-size:15px;font-weight:600;z-index:99999;box-shadow:0 4px 18px rgba(0,0,0,0.2);opacity:0;transition:opacity 0.35s ease;pointer-events:none;min-width:180px;text-align:center;';
                document.body.appendChild(toast);
            }
            if (type === 'heart') toast.style.background = '#e74c3c';
            else toast.style.background = '#27ae60';
            toast.textContent = msg;
            // Reset opacity to 0 first, force reflow, then fade in
            toast.style.opacity = '0';
            clearTimeout(toast._timer);
            void toast.offsetWidth; // trigger reflow so transition fires
            toast.style.opacity = '1';
            toast._timer = setTimeout(() => {
                toast.style.opacity = '0';
            }, 2500);
        }
    </script>

    @yield('js')


</body>

</html>
