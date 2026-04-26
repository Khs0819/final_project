<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    function checkout()
    {
        return view('front.checkout');
    }

    function store(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:30',
            'customer_address' => 'required|string|max:500',
            'receipt_image'    => 'required|image|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'cart_items'       => 'required|string',
        ]);

        $cartItems = json_decode($request->cart_items, true);

        if (empty($cartItems)) {
            return back()->withErrors(['cart_items' => '��� ������ �����.'])->withInput();
        }

        $total = collect($cartItems)->sum(fn($item) => ($item['price'] ?? 0) * ($item['qty'] ?? 1));

        $receiptPath = $request->file('receipt_image')->store('receipts', 'public');

        Payment::create([
            'price'            => $total,
            'status'           => 'pending',
            'transaction_id'   => null,
            'product_id'       => null,
            'user_id'          => Auth::id(),
            'receipt_image'    => $receiptPath,
            'customer_name'    => $request->customer_name,
            'customer_phone'   => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'notes'            => $request->notes,
            'cart_items'       => $cartItems,
        ]);

        return view('front.payment-success');
    }

    function myOrders()
    {
        $orders = Payment::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('front.my-orders', compact('orders'));
    }
}
