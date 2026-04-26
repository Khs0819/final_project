@extends('front.layout.master')
@section('title', __('Checkout') . ' | ' . env('APP_NAME'))

@section('css')
    <style>
        .checkout-page {
            max-width: 1100px;
            margin: 60px auto;
            padding: 0 20px 80px;
        }

        .checkout-page h1 {
            font-size: 28px;
            font-weight: 700;
            color: #222;
            margin-bottom: 8px;
        }

        .checkout-page .breadcrumb-text {
            font-size: 14px;
            color: #888;
            margin-bottom: 40px;
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 32px;
            align-items: start;
        }

        @media (max-width: 768px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ── Left Panel ── */
        .checkout-panel {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.07);
            overflow: hidden;
        }

        .checkout-panel-header {
            background: #27ae60;
            color: #fff;
            padding: 18px 24px;
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkout-panel-body {
            padding: 24px;
        }

        /* Bank info */
        .bank-info-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .bank-info-row:last-child {
            border-bottom: none;
        }

        .bank-info-icon {
            width: 40px;
            height: 40px;
            background: #e8f8ef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #27ae60;
            font-size: 16px;
            flex-shrink: 0;
        }

        .bank-info-label {
            font-size: 12px;
            color: #999;
            margin-bottom: 3px;
        }

        .bank-info-value {
            font-size: 15px;
            font-weight: 700;
            color: #222;
            letter-spacing: 0.5px;
            cursor: pointer;
            user-select: all;
        }

        .copy-hint {
            font-size: 11px;
            color: #aaa;
            margin-top: 2px;
        }

        /* Order summary */
        #order-items-container {
            min-height: 60px;
        }

        .order-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #f5f5f5;
        }

        .order-item img {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 8px;
            flex-shrink: 0;
        }

        .order-item-info {
            flex: 1;
            min-width: 0;
        }

        .order-item-name {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .order-item-qty {
            font-size: 12px;
            color: #888;
        }

        .order-item-price {
            font-size: 14px;
            font-weight: 700;
            color: #27ae60;
            flex-shrink: 0;
        }

        .order-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0 0;
            font-size: 17px;
            font-weight: 700;
            color: #222;
            border-top: 2px solid #f0f0f0;
            margin-top: 8px;
        }

        .order-total-row span:last-child {
            color: #27ae60;
        }

        .empty-cart-msg {
            text-align: center;
            padding: 30px;
            color: #aaa;
            font-size: 14px;
        }

        /* ── Right Panel (Form) ── */
        .form-section-title {
            font-size: 14px;
            font-weight: 700;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin: 0 0 16px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #444;
            margin-bottom: 6px;
        }

        .form-group label .required {
            color: #e74c3c;
            margin-inline-start: 3px;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #e5e5e5;
            border-radius: 8px;
            font-size: 14px;
            color: #333;
            transition: border-color 0.2s;
            background: #fafafa;
        }

        .form-control:focus {
            outline: none;
            border-color: #27ae60;
            background: #fff;
        }

        .form-control.is-invalid {
            border-color: #e74c3c;
        }

        .invalid-msg {
            font-size: 12px;
            color: #e74c3c;
            margin-top: 4px;
        }

        .upload-area {
            border: 2px dashed #d0d0d0;
            border-radius: 10px;
            padding: 28px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
            background: #fafafa;
            position: relative;
        }

        .upload-area:hover,
        .upload-area.dragover {
            border-color: #27ae60;
            background: #f0faf5;
        }

        .upload-area input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .upload-area i {
            font-size: 32px;
            color: #ccc;
            margin-bottom: 10px;
        }

        .upload-area p {
            font-size: 13px;
            color: #888;
            margin: 0;
        }

        .upload-area .upload-selected {
            font-size: 13px;
            color: #27ae60;
            font-weight: 600;
            margin-top: 6px;
        }

        #receipt-preview {
            margin-top: 12px;
            display: none;
        }

        #receipt-preview img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }

        .submit-btn {
            width: 100%;
            background: #27ae60;
            color: #fff;
            border: none;
            padding: 15px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .submit-btn:hover {
            background: #219150;
        }

        .submit-btn:disabled {
            background: #aaa;
            cursor: not-allowed;
        }

        .notice-box {
            background: #fff9e6;
            border: 1px solid #f5c518;
            border-radius: 8px;
            padding: 14px 18px;
            font-size: 13px;
            color: #7a6000;
            margin-bottom: 24px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        .notice-box i {
            color: #f5c518;
            margin-top: 2px;
            flex-shrink: 0;
        }
    </style>
@endsection

@section('content')
    <div class="checkout-page">
        <h1>{{ __('Checkout') }}</h1>
        <p class="breadcrumb-text">
            <a href="{{ route('front.index') }}" style="color:#27ae60;">{{ __('Home') }}</a>
            &rsaquo;
            <a href="{{ route('front.cart') }}" style="color:#27ae60;">{{ __('Cart') }}</a>
            &rsaquo; {{ __('Checkout') }}
        </p>

        @if ($errors->any())
            <div class="notice-box" style="background:#fdecea;border-color:#e74c3c;color:#c0392b;">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="notice-box">
            <i class="fa-solid fa-circle-info"></i>
            <div>
                قم بتحويل المبلغ إلى الحساب أدناه، ثم ارفق صورة إشعار التحويل وأكمل بياناتك. سيتم تأكيد طلبك بعد مراجعة
                الإشعار من قِبَل الإدارة.
            </div>
        </div>

        <form id="checkout-form" action="{{ route('front.checkout.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="cart_items" id="cart_items_input">

            <div class="checkout-grid">

                {{-- ── Left: Bank Info + Order Summary ── --}}
                <div>
                    {{-- Bank Account Info --}}
                    <div class="checkout-panel" style="margin-bottom:24px;">
                        <div class="checkout-panel-header">
                            <i class="fa-solid fa-building-columns"></i>
                            بيانات الحساب البنكي
                        </div>
                        <div class="checkout-panel-body">
                            @if (!empty($settings['bank_name']))
                                <div class="bank-info-row">
                                    <div class="bank-info-icon"><i class="fa-solid fa-landmark"></i></div>
                                    <div>
                                        <div class="bank-info-label">اسم البنك</div>
                                        <div class="bank-info-value">{{ $settings['bank_name'] }}</div>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($settings['bank_account_number']))
                                <div class="bank-info-row">
                                    <div class="bank-info-icon"><i class="fa-solid fa-hashtag"></i></div>
                                    <div>
                                        <div class="bank-info-label">رقم الحساب</div>
                                        <div class="bank-info-value" onclick="copyText(this)" title="انقر للنسخ">
                                            {{ $settings['bank_account_number'] }}</div>
                                        <div class="copy-hint">انقر للنسخ</div>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($settings['bank_iban']))
                                <div class="bank-info-row">
                                    <div class="bank-info-icon"><i class="fa-solid fa-credit-card"></i></div>
                                    <div>
                                        <div class="bank-info-label">رقم الآيبان (IBAN)</div>
                                        <div class="bank-info-value" onclick="copyText(this)" title="انقر للنسخ">
                                            {{ $settings['bank_iban'] }}</div>
                                        <div class="copy-hint">انقر للنسخ</div>
                                    </div>
                                </div>
                            @endif
                            @if (empty($settings['bank_name']) && empty($settings['bank_account_number']) && empty($settings['bank_iban']))
                                <p style="color:#aaa;font-size:13px;text-align:center;padding:10px 0;">
                                    لم يتم إعداد بيانات الحساب البنكي بعد.
                                </p>
                            @endif
                        </div>
                    </div>

                    {{-- Order Summary --}}
                    <div class="checkout-panel">
                        <div class="checkout-panel-header">
                            <i class="fa-solid fa-receipt"></i>
                            ملخص الطلب
                        </div>
                        <div class="checkout-panel-body">
                            <div id="order-items-container">
                                <div class="empty-cart-msg">
                                    <i class="fa-solid fa-spinner fa-spin"></i> جاري التحميل...
                                </div>
                            </div>
                            <div class="order-total-row" id="order-total-row" style="display:none;">
                                <span>الإجمالي</span>
                                <span id="order-total-value">$0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ── Right: Customer Form ── --}}
                <div class="checkout-panel">
                    <div class="checkout-panel-header">
                        <i class="fa-solid fa-user-pen"></i>
                        بيانات المشتري وإشعار التحويل
                    </div>
                    <div class="checkout-panel-body">

                        <p class="form-section-title">بيانات التواصل</p>

                        <div class="form-group">
                            <label>الاسم الكامل <span class="required">*</span></label>
                            <input type="text" name="customer_name"
                                class="form-control @error('customer_name') is-invalid @enderror"
                                placeholder="أدخل اسمك الكامل" value="{{ old('customer_name', Auth::user()->name) }}"
                                required>
                            @error('customer_name')
                                <div class="invalid-msg">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>رقم الهاتف <span class="required">*</span></label>
                            <input type="tel" name="customer_phone"
                                class="form-control @error('customer_phone') is-invalid @enderror"
                                placeholder="مثال: 059XXXXXXX" value="{{ old('customer_phone') }}" required>
                            @error('customer_phone')
                                <div class="invalid-msg">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>عنوان التوصيل <span class="required">*</span></label>
                            <textarea name="customer_address" class="form-control @error('customer_address') is-invalid @enderror"
                                placeholder="المدينة، الحي، الشارع..." rows="2" required>{{ old('customer_address') }}</textarea>
                            @error('customer_address')
                                <div class="invalid-msg">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>ملاحظات إضافية</label>
                            <textarea name="notes" class="form-control" placeholder="أي تعليمات خاصة بالطلب..." rows="2">{{ old('notes') }}</textarea>
                        </div>

                        <hr style="border:none;border-top:1.5px solid #f0f0f0;margin:24px 0;">

                        <p class="form-section-title">إشعار التحويل البنكي</p>

                        <div class="form-group">
                            <label>صورة إشعار التحويل <span class="required">*</span></label>
                            <div class="upload-area" id="upload-area">
                                <input type="file" name="receipt_image" id="receipt_file" accept="image/*,.pdf"
                                    required>
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                <p>اسحب الصورة هنا أو <strong style="color:#27ae60;">انقر للرفع</strong></p>
                                <p style="font-size:11px;color:#bbb;margin-top:4px;">JPG، PNG، WEBP، PDF — حد أقصى 5
                                    ميغابايت</p>
                                <div class="upload-selected" id="upload-selected-name" style="display:none;"></div>
                            </div>
                            @error('receipt_image')
                                <div class="invalid-msg">{{ $message }}</div>
                            @enderror
                            <div id="receipt-preview"></div>
                        </div>

                        <button type="submit" class="submit-btn" id="submit-btn">
                            <i class="fa-solid fa-paper-plane"></i>
                            تأكيد الطلب وإرسال الإشعار
                        </button>

                    </div>
                </div>

            </div>
        </form>
    </div>

    <script>
        // ── Populate order summary from localStorage ──
        (function() {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const container = document.getElementById('order-items-container');
            const totalRow = document.getElementById('order-total-row');
            const totalVal = document.getElementById('order-total-value');
            const cartInput = document.getElementById('cart_items_input');

            if (!cart.length) {
                container.innerHTML =
                    '<div class="empty-cart-msg"><i class="fa-solid fa-cart-shopping" style="font-size:28px;color:#ddd;display:block;margin-bottom:8px;"></i>سلة التسوق فارغة</div>';
                document.getElementById('submit-btn').disabled = true;
                return;
            }

            let html = '';
            let total = 0;
            cart.forEach(item => {
                const subtotal = (item.price || 0) * (item.qty || 1);
                total += subtotal;
                html += `
                <div class="order-item">
                    <img src="${item.image || ''}" alt="${item.name || ''}" onerror="this.style.display='none'">
                    <div class="order-item-info">
                        <div class="order-item-name">${item.name || ''}</div>
                        <div class="order-item-qty">الكمية: ${item.qty || 1}</div>
                    </div>
                    <div class="order-item-price">$${subtotal.toFixed(2)}</div>
                </div>
            `;
            });

            container.innerHTML = html;
            totalVal.textContent = '$' + total.toFixed(2);
            totalRow.style.display = 'flex';
            cartInput.value = JSON.stringify(cart);
        })();

        // ── Receipt file upload preview ──
        const fileInput = document.getElementById('receipt_file');
        const uploadArea = document.getElementById('upload-area');
        const selectedName = document.getElementById('upload-selected-name');
        const preview = document.getElementById('receipt-preview');

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (!file) return;
            selectedName.textContent = file.name;
            selectedName.style.display = 'block';

            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.innerHTML = `<img src="${e.target.result}" alt="Receipt Preview">`;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML =
                    '<div style="font-size:13px;color:#888;margin-top:8px;"><i class="fa-solid fa-file-pdf" style="color:#e74c3c;"></i> ملف PDF محدد</div>';
                preview.style.display = 'block';
            }
        });

        uploadArea.addEventListener('dragover', e => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('dragover'));
        uploadArea.addEventListener('drop', e => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            fileInput.files = e.dataTransfer.files;
            fileInput.dispatchEvent(new Event('change'));
        });

        // ── Copy to clipboard ──
        function copyText(el) {
            navigator.clipboard.writeText(el.textContent.trim()).then(() => {
                const original = el.textContent;
                el.textContent = '✓ تم النسخ';
                el.style.color = '#27ae60';
                setTimeout(() => {
                    el.textContent = original;
                    el.style.color = '';
                }, 1500);
            });
        }

        // ── On submit: clear cart ──
        document.getElementById('checkout-form').addEventListener('submit', function() {
            document.getElementById('submit-btn').disabled = true;
            document.getElementById('submit-btn').innerHTML =
                '<i class="fa-solid fa-spinner fa-spin"></i> جاري الإرسال...';
        });
    </script>
@endsection
