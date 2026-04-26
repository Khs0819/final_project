@extends('front.layout.master')
@section('title', (app()->getLocale() === 'ar' ? 'طلباتي' : 'My Orders') . ' | ' . env('APP_NAME'))

@section('css')
    <style>
        .orders-page {
            max-width: 860px;
            margin: 50px auto 80px;
            padding: 0 20px;
        }

        .orders-page h1 {
            font-size: 26px;
            font-weight: 700;
            color: #222;
            margin-bottom: 6px;
        }

        .orders-page .subtitle {
            color: #777;
            font-size: 14px;
            margin-bottom: 32px;
        }

        .order-card {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 14px;
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            transition: box-shadow 0.2s;
        }

        .order-card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.10);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 22px;
            border-bottom: 1px solid #f0f0f0;
            flex-wrap: wrap;
            gap: 10px;
            background: #fafafa;
        }

        .order-meta {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
        }

        .order-meta-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .order-meta-item .label {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .order-meta-item .value {
            font-size: 14px;
            color: #333;
            font-weight: 600;
        }

        .status-badge {
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-completed {
            background: #d1f0e0;
            color: #155724;
        }

        .status-canceled {
            background: #f8d7da;
            color: #721c24;
        }

        .order-body {
            padding: 18px 22px;
        }

        .order-items-grid {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .order-item-thumb {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f8f8f8;
            border-radius: 8px;
            padding: 8px 12px;
            min-width: 0;
        }

        .order-item-thumb img {
            width: 46px;
            height: 46px;
            object-fit: cover;
            border-radius: 6px;
            flex-shrink: 0;
        }

        .order-item-thumb .item-info {
            font-size: 13px;
            color: #444;
        }

        .order-item-thumb .item-info .name {
            font-weight: 600;
            color: #222;
            max-width: 140px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .order-item-thumb .item-info .qty-price {
            color: #777;
            margin-top: 2px;
        }

        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #f0f0f0;
            padding: 12px 22px;
            flex-wrap: wrap;
            gap: 8px;
        }

        .order-total {
            font-size: 16px;
            font-weight: 700;
            color: #27ae60;
        }

        .order-date-label {
            font-size: 13px;
            color: #999;
        }

        .empty-orders {
            text-align: center;
            padding: 80px 20px;
            color: #888;
        }

        .empty-orders i {
            font-size: 56px;
            color: #ddd;
            display: block;
            margin-bottom: 18px;
        }

        .empty-orders h3 {
            font-size: 20px;
            color: #555;
            margin-bottom: 10px;
        }

        .empty-orders p {
            font-size: 14px;
            margin-bottom: 24px;
        }

        .btn-green {
            display: inline-block;
            background: #27ae60;
            color: #fff;
            padding: 11px 26px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-green:hover {
            background: #219150;
            color: #fff;
        }

        .status-explanation {
            display: flex;
            gap: 6px;
            align-items: center;
            font-size: 12px;
            color: #666;
            margin-top: 4px;
        }

        .status-explanation i {
            font-size: 12px;
        }
    </style>
@endsection

@section('content')
    <div class="orders-page">
        <h1>
            <i class="fa-solid fa-box" style="margin-inline-end:10px;color:#27ae60;"></i>
            {{ app()->getLocale() === 'ar' ? 'طلباتي' : 'My Orders' }}
        </h1>
        <p class="subtitle">
            {{ app()->getLocale() === 'ar' ? 'تتبع حالة طلباتك هنا' : 'Track the status of your orders here' }}
        </p>

        @if ($orders->isEmpty())
            <div class="empty-orders">
                <i class="fa-solid fa-box-open"></i>
                <h3>{{ app()->getLocale() === 'ar' ? 'لا توجد طلبات بعد' : 'No orders yet' }}</h3>
                <p>{{ app()->getLocale() === 'ar' ? 'لم تقم بأي طلبات حتى الآن. ابدأ التسوق الآن!' : 'You haven\'t placed any orders yet. Start shopping!' }}
                </p>
                <a href="{{ route('front.products') }}" class="btn-green">
                    <i class="fa-solid fa-bag-shopping" style="margin-inline-end:6px;"></i>
                    {{ app()->getLocale() === 'ar' ? 'تصفح المنتجات' : 'Browse Products' }}
                </a>
            </div>
        @else
            @foreach ($orders as $order)
                @php
                    $statusLabels = [
                        'pending' => ['ar' => 'قيد المراجعة', 'en' => 'Pending Review'],
                        'completed' => ['ar' => 'تم التأكيد', 'en' => 'Confirmed'],
                        'canceled' => ['ar' => 'ملغي', 'en' => 'Canceled'],
                    ];
                    $statusDesc = [
                        'pending' => [
                            'ar' => 'جاري مراجعة إشعار التحويل من قِبَل الفريق',
                            'en' => 'Transfer receipt is being reviewed by our team',
                        ],
                        'completed' => [
                            'ar' => 'تم التحقق من الدفع وسيتم شحن طلبك قريباً',
                            'en' => 'Payment verified, your order will be shipped soon',
                        ],
                        'canceled' => [
                            'ar' => 'تم إلغاء هذا الطلب. يرجى التواصل معنا لمزيد من المعلومات',
                            'en' => 'This order was canceled. Please contact us for more information',
                        ],
                    ];
                    $locale = app()->getLocale();
                    $label = $statusLabels[$order->status][$locale] ?? $order->status;
                    $desc = $statusDesc[$order->status][$locale] ?? '';
                    $items = $order->cart_items ?? [];
                @endphp

                <div class="order-card">
                    {{-- Order Header --}}
                    <div class="order-header">
                        <div class="order-meta">
                            <div class="order-meta-item">
                                <span class="label">{{ $locale === 'ar' ? 'رقم الطلب' : 'Order #' }}</span>
                                <span class="value">#{{ $order->id }}</span>
                            </div>
                            <div class="order-meta-item">
                                <span class="label">{{ $locale === 'ar' ? 'التاريخ' : 'Date' }}</span>
                                <span class="value">{{ $order->created_at->format('d M Y') }}</span>
                            </div>
                            <div class="order-meta-item">
                                <span class="label">{{ $locale === 'ar' ? 'الإجمالي' : 'Total' }}</span>
                                <span class="value" style="color:#27ae60;">{{ number_format($order->price, 2) }} $</span>
                            </div>
                        </div>

                        <div>
                            <span class="status-badge status-{{ $order->status }}">{{ $label }}</span>
                        </div>
                    </div>

                    {{-- Order Items --}}
                    <div class="order-body">
                        @if (!empty($items))
                            <div class="order-items-grid">
                                @foreach ($items as $item)
                                    <div class="order-item-thumb">
                                        <img src="{{ $item['image'] ?? asset('assets/img/no-image.png') }}"
                                            alt="{{ $item['name'] ?? '' }}"
                                            onerror="this.src='{{ asset('assets/img/no-image.png') }}'">
                                        <div class="item-info">
                                            <div class="name">{{ $item['name'] ?? '' }}</div>
                                            <div class="qty-price">
                                                × {{ $item['qty'] ?? 1 }}
                                                &nbsp;·&nbsp;
                                                {{ number_format(($item['price'] ?? 0) * ($item['qty'] ?? 1), 2) }} $
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Status explanation --}}
                        <div class="status-explanation">
                            @if ($order->status === 'pending')
                                <i class="fa-solid fa-clock" style="color:#856404;"></i>
                            @elseif($order->status === 'completed')
                                <i class="fa-solid fa-circle-check" style="color:#155724;"></i>
                            @else
                                <i class="fa-solid fa-circle-xmark" style="color:#721c24;"></i>
                            @endif
                            {{ $desc }}
                        </div>
                    </div>

                    {{-- Order Footer --}}
                    <div class="order-footer">
                        <div class="order-date-label">
                            <i class="fa-regular fa-calendar" style="margin-inline-end:4px;"></i>
                            {{ $order->created_at->diffForHumans() }}
                        </div>
                        @if (!empty($order->customer_address))
                            <div style="font-size:13px;color:#666;">
                                <i class="fa-solid fa-location-dot" style="margin-inline-end:4px;color:#27ae60;"></i>
                                {{ $order->customer_address }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endsection
