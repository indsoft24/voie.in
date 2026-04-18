<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'area', 'images'])->latest()->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $areas = Area::where('is_active', true)->get();

        return view('admin.products.create', compact('categories', 'areas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'area_id' => 'nullable|exists:areas,id',
            'price' => 'required|numeric|min:0',
            'compare_at_price' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|unique:products,sku',
            'stock_quantity' => 'required|integer|min:0',
            'model' => 'nullable|string',
            'material' => 'nullable|string',
            'color' => 'nullable|string',
            'shape' => 'nullable|string',
            'size' => 'nullable|string',
            'installation_type' => 'nullable|string',
            'features' => 'nullable|string',
            'specifications' => 'nullable|string',
            'package_contents' => 'nullable|string',
            'faqs' => 'nullable|string',
            'warranty_info' => 'nullable|string',
            'warranty_period' => 'nullable|string',
            'return_policy' => 'nullable|string',
            'country_of_origin' => 'nullable|string',
            'video_url' => 'nullable|url',
            'is_featured' => 'sometimes|boolean',
            'is_new_arrival' => 'sometimes|boolean',
            'is_best_seller' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Handle boolean checkboxes
        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['is_new_arrival'] = $request->has('is_new_arrival') ? true : false;
        $validated['is_best_seller'] = $request->has('is_best_seller') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $validated['slug'] = Str::slug($validated['name']);

        // Ensure unique slug
        $count = Product::where('slug', $validated['slug'])->count();
        if ($count > 0) {
            $validated['slug'] .= '-'.($count + 1);
        }

        $product = Product::create($validated);

        // Handle images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                if ($image->isValid()) {
                    $path = $image->store('products', 'public');
                    $product->images()->create([
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'sort_order' => $index,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');
    }

    public function edit($id)
    {
        $product = Product::with('images')->findOrFail($id);
        $categories = Category::where('is_active', true)->get();
        $areas = Area::where('is_active', true)->get();

        return view('admin.products.edit', compact('product', 'categories', 'areas'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'area_id' => 'nullable|exists:areas,id',
            'price' => 'required|numeric|min:0',
            'compare_at_price' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|unique:products,sku,'.$id,
            'stock_quantity' => 'required|integer|min:0',
            'model' => 'nullable|string',
            'material' => 'nullable|string',
            'color' => 'nullable|string',
            'shape' => 'nullable|string',
            'size' => 'nullable|string',
            'installation_type' => 'nullable|string',
            'features' => 'nullable|string',
            'specifications' => 'nullable|string',
            'package_contents' => 'nullable|string',
            'faqs' => 'nullable|string',
            'warranty_info' => 'nullable|string',
            'warranty_period' => 'nullable|string',
            'return_policy' => 'nullable|string',
            'country_of_origin' => 'nullable|string',
            'video_url' => 'nullable|url',
            'is_featured' => 'sometimes|boolean',
            'is_new_arrival' => 'sometimes|boolean',
            'is_best_seller' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Handle boolean checkboxes
        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        $validated['is_new_arrival'] = $request->has('is_new_arrival') ? true : false;
        $validated['is_best_seller'] = $request->has('is_best_seller') ? true : false;
        $validated['is_active'] = $request->has('is_active') ? true : false;

        if ($product->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']);
            $count = Product::where('slug', $validated['slug'])->where('id', '!=', $id)->count();
            if ($count > 0) {
                $validated['slug'] .= '-'.($count + 1);
            }
        }

        $product->update($validated);

        // Handle new images
        if ($request->hasFile('images')) {
            $existingCount = $product->images()->count();
            foreach ($request->file('images') as $index => $image) {
                if ($image->isValid()) {
                    $path = $image->store('products', 'public');
                    $product->images()->create([
                        'image_path' => $path,
                        'is_primary' => $existingCount === 0 && $index === 0,
                        'sort_order' => $existingCount + $index,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Delete images
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }
}
