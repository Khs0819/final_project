@extends('dashboard.layout.app')

@section('title', 'Payment Details | ' . env('APP_NAME'))

@section('content')
    <h1 class="h3 mb-2 text-gray-800">Payment #{{ $payment->id }}</h1>
    <p class="mb-4 text-muted">
        Placed: {{ $payment->created_at->format('d M Y, H:i') }}
        &nbsp;|&nbsp;
        @php
            $statusClass = match ($payment->status) {
                'completed' => 'success',
                'canceled' => 'danger',
                'refunded' => 'dark',
                default => 'warning',
            };
        @endphp
        <span class="badge badge-{{ $statusClass }} px-3 py-2" style="font-size:13px;">
            {{ Str::ucfirst($payment->status) }}
        </span>
    </p>

    @if (session('msg'))
        <div class="alert alert-{{ session('type') ?? 'success' }} alert-dismissible fade show">
            {{ session('msg') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    <div class="row">

        {{-- ── Left Column ── --}}
        <div class="col-lg-8">

            {{-- Cart Items --}}
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Ordered Items</h6>
                    <strong class="text-success">${{ number_format($payment->price, 2) }}</strong>
                </div>
                <div class="card-body p-0">
                    @if ($payment->cart_items && count($payment->cart_items))
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Unit Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payment->cart_items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if (!empty($item['image']))
                                                    <img src="{{ $item['image'] }}" alt="" width="44"
                                                        height="44"
                                                        style="object-fit:cover;border-radius:6px;margin-right:10px;">
                                                @endif
                                                <span>{{ $item['name'] ?? '—' }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $item['qty'] ?? 1 }}</td>
                                        <td>${{ number_format($item['price'] ?? 0, 2) }}</td>
                                        <td>${{ number_format(($item['price'] ?? 0) * ($item['qty'] ?? 1), 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-light">
                                    <td colspan="3" class="text-right font-weight-bold">Total</td>
                                    <td class="font-weight-bold text-success">${{ number_format($payment->price, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    @elseif ($payment->product)
                        <div class="p-4">
                            <strong>{{ $payment->product->trans_name }}</strong> —
                            ${{ number_format($payment->price, 2) }}
                        </div>
                    @else
                        <div class="p-4 text-muted">No item details available.</div>
                    @endif
                </div>
            </div>

            {{-- Transfer Receipt --}}
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Bank Transfer Receipt</h6>
                </div>
                <div class="card-body text-center">
                    @if ($payment->receipt_image)
                        @php
                            $ext = strtolower(pathinfo($payment->receipt_image, PATHINFO_EXTENSION));
                        @endphp
                        @if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']))
                            <a href="{{ asset('storage/' . $payment->receipt_image) }}" target="_blank">
                                <img src="{{ asset('storage/' . $payment->receipt_image) }}" alt="Receipt"
                                    style="max-width:100%;max-height:420px;border-radius:10px;border:1px solid #e0e0e0;">
                            </a>
                            <p class="mt-2 text-muted" style="font-size:12px;">انقر على الصورة لعرضها بالحجم الكامل</p>
                        @elseif($ext === 'pdf')
                            <a href="{{ asset('storage/' . $payment->receipt_image) }}" target="_blank"
                                class="btn btn-outline-danger">
                                <i class="fas fa-file-pdf mr-1"></i> Open PDF Receipt
                            </a>
                        @endif
                    @else
                        <p class="text-muted mb-0">No receipt uploaded.</p>
                    @endif
                </div>
            </div>

        </div>

        {{-- ── Right Column ── --}}
        <div class="col-lg-4">

            {{-- Customer Info --}}
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Customer Information</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item px-0">
                            <small class="text-muted d-block">Name (Account)</small>
                            <strong>{{ $payment->user->name }}</strong>
                        </li>
                        <li class="list-group-item px-0">
                            <small class="text-muted d-block">Email</small>
                            {{ $payment->user->email }}
                        </li>
                        @if ($payment->customer_name)
                            <li class="list-group-item px-0">
                                <small class="text-muted d-block">Transfer Sender Name</small>
                                {{ $payment->customer_name }}
                            </li>
                        @endif
                        @if ($payment->customer_phone)
                            <li class="list-group-item px-0">
                                <small class="text-muted d-block">Phone</small>
                                {{ $payment->customer_phone }}
                            </li>
                        @endif
                        @if ($payment->customer_address)
                            <li class="list-group-item px-0">
                                <small class="text-muted d-block">Delivery Address</small>
                                {{ $payment->customer_address }}
                            </li>
                        @endif
                        @if ($payment->notes)
                            <li class="list-group-item px-0">
                                <small class="text-muted d-block">Notes</small>
                                {{ $payment->notes }}
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            {{-- Actions --}}
            @if ($payment->status === 'pending')
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3" style="font-size:13px;">
                            بعد التحقق من صورة الإشعار، قم بتأكيد الدفعة أو رفضها.
                        </p>
                        <form action="{{ route('dashboard.payments.approve', $payment->id) }}" method="POST"
                            class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success btn-block"
                                onclick="return confirm('تأكيد الدفعة وتغيير الحالة إلى مكتملة؟')">
                                <i class="fas fa-check mr-1"></i> تأكيد الدفعة
                            </button>
                        </form>
                        <form action="{{ route('dashboard.payments.reject', $payment->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-block"
                                onclick="return confirm('رفض هذه الدفعة؟')">
                                <i class="fas fa-times mr-1"></i> رفض الدفعة
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Order Stats --}}
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Customer Order Stats</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>Total Orders</span>
                            <strong>{{ $payment->user->payments->count() }}</strong>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>Total Spent</span>
                            <strong>${{ number_format($payment->user->payments->sum('price'), 2) }}</strong>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
@endsection
