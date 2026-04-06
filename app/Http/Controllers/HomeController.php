<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Article;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with('category')
            ->where('is_featured', true)
            ->where('stock', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::withCount('products')->get();

        $latestProducts = Product::with('category')
            ->where('stock', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        $articles = Article::published()
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact(
            'featuredProducts',
            'categories',
            'latestProducts',
            'articles'
        ));
    }
}