@extends('front.layout.master')
@section('title', __('Favorites') . ' | ' . env('APP_NAME'))

@section('css')
    <style>
        .fav-page {
            max-width: 1100px;
            margin: 60px auto;
            padding: 0 20px 60px;
        }

        .fav-page h1 {
            font-size: 26px;
            font-weight: 700;
            color: #222;
            margin-bottom: 30px;
        }

        .fav-empty {
            text-align: center;
            padding: 80px 20px;
            color: #888;
        }

        .fav-empty i {
            font-size: 60px;
            color: #ddd;
            margin-bottom: 20px;
        }

        .fav-empty p {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .fav-empty a {
            display: inline-block;
            background: #27ae60;
            color: #fff;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .fav-empty a:hover {
            background: #219150;
        }

        .fav-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: flex-start;
        }

        .fav-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 260px;
            position: relative;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .fav-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        .fav-card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            object-position: top;
            display: block;
        }

        .fav-card-info {
            padding: 12px;
        }

        .fav-card-name {
            font-size: 15px;
            font-weight: 600;
            color: #222;
            margin-bottom: 6px;
        }

        .fav-card-price {
            font-size: 15px;
            font-weight: 700;
            color: #27ae60;
            margin-bottom: 10px;
        }

        .fav-card-actions {
            display: flex;
            gap: 8px;
        }

        .btn-add-cart {
            flex: 1;
            background: #27ae60;
            color: #fff;
            border: none;
            padding: 8px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-add-cart:hover {
            background: #219150;
        }

        .btn-remove-fav {
            background: #fee2e2;
            color: #e74c3c;
            border: none;
            padding: 8px 12px;
            border-radius: 7px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-remove-fav:hover {
            background: #fca5a5;
        }
    </style>
@endsection

@section('content')
    <div class="fav-page">
        <h1><i class="fa-regular fa-heart" style="color:#e74c3c;margin-right:10px;"></i>{{ __('My Favorites') }}</h1>

        <div id="fav-container">
            <div class="fav-grid" id="fav-grid"></div>
        </div>

        <div id="fav-empty" class="fav-empty" style="display:none;">
            <i class="fa-regular fa-heart"></i>
            <p>{{ __('No favorites yet') }}</p>
            <a href="{{ route('front.index') }}">{{ __('Discover Products') }}</a>
        </div>
    </div>
@endsection

@section('js')
    <script>
        function renderFavorites() {
            const favorites = JSON.parse(localStorage.getItem('favorites') || '[]');
            const grid = document.getElementById('fav-grid');
            const emptyMsg = document.getElementById('fav-empty');

            if (favorites.length === 0) {
                grid.innerHTML = '';
                emptyMsg.style.display = 'block';
                return;
            }

            emptyMsg.style.display = 'none';
            grid.innerHTML = '';

            favorites.forEach((item, index) => {
                const card = document.createElement('div');
                card.className = 'fav-card';
                card.innerHTML = `
                <img src="${item.image}" onerror="this.src='{{ asset('assets/img/Rectangle 2.png') }}'">
                <div class="fav-card-info">
                    <div class="fav-card-name">${item.name}</div>
                    <div class="fav-card-price">$${parseFloat(item.price).toFixed(2)}</div>
                    <div class="fav-card-actions">
                        <button class="btn-add-cart" onclick="addToCartFromFav(${index})">
                            <i class="fa-solid fa-cart-shopping"></i> {{ __('Add to Cart') }}
                        </button>
                        <button class="btn-remove-fav" onclick="removeFav(${index})">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>`;
                grid.appendChild(card);
            });
        }

        function removeFav(index) {
            const favorites = JSON.parse(localStorage.getItem('favorites') || '[]');
            favorites.splice(index, 1);
            localStorage.setItem('favorites', JSON.stringify(favorites));
            renderFavorites();
        }

        function addToCartFromFav(index) {
            const favorites = JSON.parse(localStorage.getItem('favorites') || '[]');
            const item = favorites[index];
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const existing = cart.find(c => c.id === item.id);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({
                    ...item,
                    qty: 1
                });
            }
            localStorage.setItem('cart', JSON.stringify(cart));
            alert('{{ __('Added to cart!') }}');
        }

        renderFavorites();
    </script>
@endsection
