<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Area;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function listing(Request $request, $areaSlug = null)
    {
        $query = Product::where('is_active', true)->with(['images', 'category', 'area']);

        // Filter by area (from route parameter or query string)
        $areaSlug = $areaSlug ?? $request->get('area');
        if ($areaSlug) {
            $area = Area::where('slug', $areaSlug)->first();
            if ($area) {
                $query->where('area_id', $area->id);
            }
        }

        // Filter by category
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by color
        if ($request->has('color')) {
            $query->where('color', $request->color);
        }

        // Filter by material
        if ($request->has('material')) {
            $query->where('material', $request->material);
        }

        // Filter by price range
        if ($request->has('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->has('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort', 'featured');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            default:
                $query->orderBy('is_featured', 'desc')->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(16);

        $areas = Area::where('is_active', true)->get();
        $categories = Category::where('is_active', true)->get();
        
        // Get unique filter values
        $colors = Product::where('is_active', true)
            ->whereNotNull('color')
            ->distinct()
            ->pluck('color')
            ->filter()
            ->values();

        $materials = Product::where('is_active', true)
            ->whereNotNull('material')
            ->distinct()
            ->pluck('material')
            ->filter()
            ->values();

        $currentArea = $areaSlug ? Area::where('slug', $areaSlug)->first() : null;

        return view('products.listing', compact('products', 'areas', 'categories', 'colors', 'materials', 'currentArea'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['images', 'category', 'area'])
            ->firstOrFail();

        // Related products
        $relatedProducts = Product::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where(function($query) use ($product) {
                $query->where('category_id', $product->category_id)
                      ->orWhere('area_id', $product->area_id);
            })
            ->with('images')
            ->limit(4)
            ->get();

        return view('products.detail', compact('product', 'relatedProducts'));
    }
}
