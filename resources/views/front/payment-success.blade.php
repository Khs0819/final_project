@extends('front.layout.master')
@section('title', __('Order Placed') . ' | ' . env('APP_NAME'))

@section('css')
    <style>
        .success-page {
            max-width: 560px;
            margin: 80px auto;
            padding: 0 20px 80px;
            text-align: center;
        }

        .success-icon {
            width: 90px;
            height: 90px;
            background: #e8f8ef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 28px;
            font-size: 40px;
            color: #27ae60;
        }

        .success-page h1 {
            font-size: 26px;
            font-weight: 700;
            color: #222;
            margin-bottom: 14px;
        }

        .success-page p {
            font-size: 15px;
            color: #666;
            line-height: 1.7;
            margin-bottom: 12px;
        }

        .success-steps {
            background: #f9f9f9;
            border-radius: 12px;
            padding: 24px 28px;
            text-align: start;
            margin: 28px 0 32px;
        }

        .success-step {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 14px;
        }

        .success-step:last-child {
            margin-bottom: 0;
        }

        .step-num {
            width: 26px;
            height: 26px;
            background: #27ae60;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .step-text {
            font-size: 14px;
            color: #444;
            line-height: 1.6;
        }

        .success-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary-green {
            background: #27ae60;
            color: #fff;
            padding: 13px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-primary-green:hover {
            background: #219150;
            color: #fff;
        }

        .btn-outline-green {
            background: transparent;
            color: #27ae60;
            border: 2px solid #27ae60;
            padding: 11px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-outline-green:hover {
            background: #27ae60;
            color: #fff;
        }
    </style>
@endsection

@section('content')
    <div class="success-page">
        <div class="success-icon">
            <i class="fa-solid fa-check"></i>
        </div>

        <h1>تم استلام طلبك!</h1>
        <p>شكراً لك على طلبك. تم إرسال إشعار التحويل بنجاح وسيتم مراجعته من قِبَل الفريق.</p>

        <div class="success-steps">
            <div class="success-step">
                <div class="step-num">1</div>
                <div class="step-text">تم استلام طلبك وإشعار التحويل البنكي.</div>
            </div>
            <div class="success-step">
                <div class="step-num">2</div>
                <div class="step-text">سيقوم فريقنا بمراجعة الإشعار والتحقق من التحويل.</div>
            </div>
            <div class="success-step">
                <div class="step-num">3</div>
                <div class="step-text">بعد التأكيد، سيتم تجهيز طلبك وإرساله إلى عنوانك.</div>
            </div>
        </div>

        <div class="success-actions">
            <a href="{{ route('front.my-orders') }}" class="btn-primary-green">
                <i class="fa-solid fa-box" style="margin-inline-end:6px;"></i>
                تتبع طلبي
            </a>
            <a href="{{ route('front.index') }}" class="btn-outline-green">
                <i class="fa-solid fa-house" style="margin-inline-end:6px;"></i>
                العودة للرئيسية
            </a>
            <a href="{{ route('front.products') }}" class="btn-outline-green">
                <i class="fa-solid fa-bag-shopping" style="margin-inline-end:6px;"></i>
                مواصلة التسوق
            </a>
        </div>
    </div>

    <script>
        // Clear cart after successful order
        localStorage.removeItem('cart');
        // Update cart count badge if exists
        const badges = document.querySelectorAll('.cart-count, #cart-count');
        badges.forEach(b => {
            b.textContent = '0';
            b.style.display = 'none';
        });
    </script>
@endsection
