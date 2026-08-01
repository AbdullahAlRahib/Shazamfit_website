<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('is_admin', false)
            ->withCount('orders')
            ->withSum(['orders as total_spent' => function ($q) {
                $q->where('status', '!=', 'cancelled');
            }], 'total_amount');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('order_status')) {
            match ($request->order_status) {
                'has_orders' => $query->has('orders'),
                'no_orders'  => $query->doesntHave('orders'),
                default      => null,
            };
        }

        if ($request->filled('joined_from')) {
            $query->whereDate('created_at', '>=', $request->joined_from);
        }
        if ($request->filled('joined_to')) {
            $query->whereDate('created_at', '<=', $request->joined_to);
        }

        $sort = $request->get('sort', 'newest');
        match ($sort) {
            'oldest'      => $query->oldest(),
            'most_orders' => $query->orderByDesc('orders_count'),
            'top_spender' => $query->orderByDesc('total_spent'),
            default       => $query->latest(),
        };

        $customers = $query->paginate(20)->withQueryString();

        $totalCustomers = User::where('is_admin', false)->count();
        $newThisMonth   = User::where('is_admin', false)->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();

        return view('admin.customers.index', compact('customers', 'totalCustomers', 'newThisMonth'));
    }

    public function show(User $customer)
    {
        abort_if($customer->is_admin, 404);

        $customer->load(['orders' => fn ($q) => $q->latest()->with('items.product')]);
        $totalSpent = $customer->orders->where('status', '!=', 'cancelled')->sum('total_amount');

        return view('admin.customers.show', compact('customer', 'totalSpent'));
    }
}
