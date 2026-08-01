<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\RecommendationService;

class HomeController extends Controller
{
    public function index(RecommendationService $recommendations)
    {
        $categories      = Category::all();
        $featuredProducts = Product::where('is_active', true)->latest()->take(8)->get();
        $recommendedProducts = $recommendations->forHome(auth()->user());

        return view('home', compact('categories', 'featuredProducts', 'recommendedProducts'));
    }
}
