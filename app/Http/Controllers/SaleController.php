<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index()
    {
        $activeSales   = Sale::active()->with('products.category')->get();
        $upcomingSales = Sale::upcoming()->get();

        return view('sales.index', compact('activeSales', 'upcomingSales'));
    }

    public function show(Sale $sale)
    {
        if (!$sale->isActive() && !$sale->isUpcoming()) {
            return redirect()->route('sales.index')
                ->with('error', 'This sale has ended.');
        }

        $products = $sale->products()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->with('category')
            ->get();

        return view('sales.show', compact('sale', 'products'));
    }
}
