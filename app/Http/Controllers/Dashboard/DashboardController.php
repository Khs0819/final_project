<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Blog;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use App\Models\Type;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    function index(): View
    {
        $stats = [
            'total_products'   => Product::count(),
            'total_customers'  => User::where('role', 'customer')->count(),
            'total_orders'     => Payment::count(),
            'pending_orders'   => Payment::where('status', 'pending')->count(),
            'completed_orders' => Payment::where('status', 'completed')->count(),
            'canceled_orders'  => Payment::where('status', 'canceled')->count(),
            'total_revenue'    => Payment::where('status', 'completed')->sum('price'),
            'total_blogs'      => Blog::count(),
            'total_types'      => Type::count(),
            'total_reviews'    => Review::count(),
        ];

        $recent_orders   = Payment::with('user')->latest()->take(6)->get();
        $monthly_revenue = Payment::where('status', 'completed')
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(price) as total')
            ->groupBy('year', 'month')
            ->orderBy('year')->orderBy('month')
            ->take(6)->get();

        return view('dashboard.index', compact('stats', 'recent_orders', 'monthly_revenue'));
    }
    function settings()
    {
        return view('dashboard.settings');
    }
    function settings_update(Request $request)
    {
        $data = $request->except('_token', '_method', 'logo');
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('uploads', 'public');
            $data['logo'] = $path;
        }
        if ($request->hasFile('about_image')) {
            $path = $request->file('about_image')->store('uploads', 'public');
            $data['about_image'] = $path;
        }
        foreach ($data as $key => $val) {
            Setting::updateOrCreate([
                'key' => $key
            ], [
                'value' => $val
            ]);
        }
        return redirect()
            ->back()
            ->with('msg', 'Settings updated successfully')
            ->with('type', 'success');
    }

    function payments()
    {
        $payments = Payment::latest()->paginate(10);

        return view('dashboard.payments', compact('payments'));
    }

    function payments_details($id)
    {
        $payment = Payment::findOrFail($id);

        return view('dashboard.payments_details', compact('payment'));
    }

    function payments_approve($id)
    {
        $payment = Payment::findOrFail($id);

        if ($payment->status === 'completed') {
            return redirect()
                ->route('dashboard.payments_details', $id)
                ->with('msg', 'الطلب مؤكد بالفعل.')
                ->with('type', 'info');
        }

        $items = $payment->cart_items ?? [];
        if (is_string($items)) {
            $items = json_decode($items, true) ?: [];
        }

        // Verify stock before approving
        foreach ($items as $item) {
            $product = Product::find($item['id'] ?? null);
            if (!$product) continue;
            if (((int) $item['qty']) > (int) $product->stock) {
                return redirect()
                    ->route('dashboard.payments_details', $id)
                    ->with('msg', 'لا يمكن التأكيد: الكمية المطلوبة من "' . $product->trans_name . '" أكبر من المخزون المتاح (' . $product->stock . ').')
                    ->with('type', 'danger');
            }
        }

        // Decrement stock
        foreach ($items as $item) {
            $product = Product::find($item['id'] ?? null);
            if (!$product) continue;
            $product->decrement('stock', (int) $item['qty']);
        }

        $payment->update(['status' => 'completed']);

        return redirect()
            ->route('dashboard.payments_details', $id)
            ->with('msg', 'تم تأكيد الدفعة وخصم الكميات من المخزون.')
            ->with('type', 'success');
    }

    function payments_reject($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update(['status' => 'canceled']);

        return redirect()
            ->route('dashboard.payments_details', $id)
            ->with('msg', 'تم رفض الدفعة.')
            ->with('type', 'danger');
    }
}
