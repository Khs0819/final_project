@extends('front.layout.master')
@section('title', __('website.nav.products') . ' | ' . env('APP_NAME'))

@section('css')
    <style>
        .products-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 50px 20px 80px;
        }

        .products-page-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .products-page-header span {
            display: block;
            font-size: 14px;
            color: #27ae60;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .products-page-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #222;
            margin-bottom: 12px;
        }

        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin-bottom: 36px;
        }

        .filter-btn {
            padding: 8px 20px;
            border-radius: 30px;
            border: 1px solid #ddd;
            background: #fff;
            font-size: 14px;
            color: #555;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #27ae60;
            color: #fff;
            border-color: #27ae60;
        }

        .products-grid-full {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 28px;
            justify-content: center;
            align-items: stretch;
        }

        .products-grid-full .product-card {
            width: 100%;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 50px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
            color: #555;
            text-decoration: none;
            transition: all 0.2s;
        }

        .pagination a:hover {
            background: #27ae60;
            color: #fff;
            border-color: #27ae60;
        }

        .pagination .active span {
            background: #27ae60;
            color: #fff;
            border-color: #27ae60;
        }
    </style>
@endsection

@section('content')
    <div class="products-page">
        <div class="products-page-header">
            <span>{{ __('website.products_subtitle') }}</span>
            <h1>{{ __('website.nav.products') }}</h1>
        </div>

        {{-- Type Filter --}}
        <div class="filter-bar">
            <a href="{{ route('front.products') }}" class="filter-btn {{ !request('type') ? 'active' : '' }}">
                {{ __('All') }}
            </a>
            @foreach ($types as $type)
                <a href="{{ route('front.products', ['type' => $type->id]) }}"
                    class="filter-btn {{ request('type') == $type->id ? 'active' : '' }}">
                    {{ $type->trans_name }}
                </a>
            @endforeach
        </div>

        <div class="products-grid-full">
            @forelse($products as $product)
                @include('front.products.box')
            @empty
                <p style="color:#888; text-align:center; width:100%; padding:40px 0;">{{ __('No products found.') }}</p>
            @endforelse
        </div>

        <div class="pagination">
            {{ $products->appends(request()->query())->links() }}
        </div>
    </div>
@endsection
