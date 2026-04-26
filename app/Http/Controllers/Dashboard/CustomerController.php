<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    function index()
    {
        $customers = User::where('role', 'customer')->withCount('payments')->latest()->paginate(10);
        return view('dashboard.customers.index', compact('customers'));
    }

    function show($id)
    {
        $customer = User::where('id', $id)->with(['payments', 'reviews'])->firstOrFail();
        return view('dashboard.customers.show', compact('customer'));
    }

    function admins()
    {
        $admins = User::where('role', 'admin')->latest()->paginate(10);
        return view('dashboard.customers.admins', compact('admins'));
    }

    function updateRole(Request $request, $id)
    {
        $request->validate(['role' => 'required|in:admin,customer']);

        $user = User::findOrFail($id);

        // Prevent removing the last admin
        if ($user->role === 'admin' && $request->role === 'customer') {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                return response()->json(['message' => 'Cannot remove the last admin'], 422);
            }
        }

        $user->update(['role' => $request->role]);
        return response()->json(['message' => 'Role updated successfully']);
    }
}
