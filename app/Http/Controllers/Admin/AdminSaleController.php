<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSaleController extends Controller
{
    public function index()
    {
        $activeSales   = Sale::active()->withCount('products')->latest()->get();
        $upcomingSales = Sale::upcoming()->withCount('products')->latest()->get();
        $expiredSales  = Sale::where('end_date', '<', now())
            ->orWhere('is_active', false)
            ->withCount('products')->latest()->take(10)->get();

        return view('admin.sales.index', compact('activeSales', 'upcomingSales', 'expiredSales'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('admin.sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'badge_label'    => 'required|string|max:20',
            'badge_color'    => 'required|string|max:20',
            'discount_type'  => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_order'      => 'nullable|numeric|min:0',
            'start_date'     => 'required|date',
            'end_date'       => 'required|date|after:start_date',
            'show_countdown' => 'nullable|boolean',
            'is_active'      => 'nullable|boolean',
            'banner_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'product_ids'    => 'nullable|array',
            'product_ids.*'  => 'exists:products,id',
        ]);

        $data = $request->only([
            'name', 'description', 'badge_label', 'badge_color',
            'discount_type', 'discount_value', 'min_order',
            'start_date', 'end_date',
        ]);

        $data['show_countdown'] = $request->boolean('show_countdown', true);
        $data['is_active']      = $request->boolean('is_active', true);

        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $request->file('banner_image')
                ->store('sales', 'public');
        }

        $sale = Sale::create($data);

        if ($request->filled('product_ids')) {
            $sale->products()->sync($request->product_ids);
        }

        return redirect()->route('admin.sales.index')
            ->with('success', 'Sale "' . $sale->name . '" created successfully!');
    }

    public function edit(Sale $sale)
    {
        $products        = Product::where('is_active', true)->orderBy('name')->get();
        $selectedProducts = $sale->products()->pluck('products.id')->toArray();
        return view('admin.sales.edit', compact('sale', 'products', 'selectedProducts'));
    }

    public function update(Request $request, Sale $sale)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'badge_label'    => 'required|string|max:20',
            'badge_color'    => 'required|string|max:20',
            'discount_type'  => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_order'      => 'nullable|numeric|min:0',
            'start_date'     => 'required|date',
            'end_date'       => 'required|date|after:start_date',
            'banner_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'product_ids'    => 'nullable|array',
            'product_ids.*'  => 'exists:products,id',
        ]);

        $data = $request->only([
            'name', 'description', 'badge_label', 'badge_color',
            'discount_type', 'discount_value', 'min_order',
            'start_date', 'end_date',
        ]);

        $data['show_countdown'] = $request->boolean('show_countdown', true);
        $data['is_active']      = $request->boolean('is_active', true);

        if ($request->hasFile('banner_image')) {
            if ($sale->banner_image) {
                Storage::disk('public')->delete($sale->banner_image);
            }
            $data['banner_image'] = $request->file('banner_image')
                ->store('sales', 'public');
        }

        $sale->update($data);
        $sale->products()->sync($request->product_ids ?? []);

        return redirect()->route('admin.sales.index')
            ->with('success', 'Sale updated successfully!');
    }

    public function destroy(Sale $sale)
    {
        if ($sale->banner_image) {
            Storage::disk('public')->delete($sale->banner_image);
        }
        $sale->delete();
        return back()->with('success', 'Sale deleted.');
    }

    public function toggle(Sale $sale)
    {
        $sale->update(['is_active' => !$sale->is_active]);
        return back()->with('success', 'Sale status updated.');
    }
}
