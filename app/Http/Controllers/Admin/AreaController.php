<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AreaController extends Controller
{
    public function index()
    {
        $areas = Area::orderBy('sort_order')->latest()->paginate(20);

        return view('admin.areas.index', compact('areas'));
    }

    public function create()
    {
        return view('admin.areas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        // Handle boolean checkbox
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $validated['slug'] = Str::slug($validated['name']);

        // Ensure unique slug
        $count = Area::where('slug', $validated['slug'])->count();
        if ($count > 0) {
            $validated['slug'] .= '-'.($count + 1);
        }

        // Handle banner image upload
        if ($request->hasFile('banner_image') && $request->file('banner_image')->isValid()) {
            $validated['banner_image'] = $request->file('banner_image')->store('areas', 'public');
        }

        Area::create($validated);

        return redirect()->route('admin.areas.index')->with('success', 'Area created successfully!');
    }

    public function edit($id)
    {
        $area = Area::findOrFail($id);

        return view('admin.areas.edit', compact('area'));
    }

    public function update(Request $request, $id)
    {
        $area = Area::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        // Handle boolean checkbox
        $validated['is_active'] = $request->has('is_active') ? true : false;

        if ($area->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']);
            $count = Area::where('slug', $validated['slug'])->where('id', '!=', $id)->count();
            if ($count > 0) {
                $validated['slug'] .= '-'.($count + 1);
            }
        }

        // Handle banner image upload
        if ($request->hasFile('banner_image') && $request->file('banner_image')->isValid()) {
            // Delete old image
            if ($area->banner_image && Storage::disk('public')->exists($area->banner_image)) {
                Storage::disk('public')->delete($area->banner_image);
            }
            $validated['banner_image'] = $request->file('banner_image')->store('areas', 'public');
        } else {
            // Preserve existing banner image if no new image is uploaded
            unset($validated['banner_image']);
        }

        $area->update($validated);

        return redirect()->route('admin.areas.index')->with('success', 'Area updated successfully!');
    }

    public function destroy($id)
    {
        $area = Area::findOrFail($id);

        // Delete banner image
        if ($area->banner_image) {
            Storage::disk('public')->delete($area->banner_image);
        }

        $area->delete();

        return redirect()->route('admin.areas.index')->with('success', 'Area deleted successfully!');
    }
}
