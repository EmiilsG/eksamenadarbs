<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $latestProducts = Product::with('user')->latest()->limit(6)->get();

        $categories = Product::query()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $topSellers = User::withCount('products')
            ->whereHas('products')
            ->orderByDesc('rating')
            ->limit(3)
            ->get();

        $stats = [
            'products' => Product::count(),
            'sellers' => Product::distinct('user_id')->count('user_id'),
            'reviews' => Review::count(),
        ];

        return view('home', compact('latestProducts', 'categories', 'topSellers', 'stats'));
    }
}
