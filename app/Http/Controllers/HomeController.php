<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Area;
use App\Models\Category;
use App\Models\InstagramPost;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $bestSellers = Product::where('is_best_seller', true)
            ->where('is_active', true)
            ->with('images')
            ->limit(8)
            ->get();

        $newArrivals = Product::where('is_new_arrival', true)
            ->where('is_active', true)
            ->with('images')
            ->limit(8)
            ->get();

        $areas = Area::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        $instagramPosts = InstagramPost::where('is_active', true)
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        return view('home', compact('bestSellers', 'newArrivals', 'areas', 'categories', 'instagramPosts'));
    }
}
