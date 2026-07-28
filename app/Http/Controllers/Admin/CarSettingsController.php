<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CarSettingsController extends Controller
{
    public function index()
    {
        $categories = CarCategory::orderBy('display_order')->get();
        return view('admin.car_settings.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'transmission' => 'nullable|in:manual,automatic',
            'description' => 'nullable|string|max:2000',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'sometimes|boolean',
            'display_order' => 'nullable|integer|min:0',
        ]);
        if (!isset($data['transmission']) || empty($data['transmission'])) {
            $data['transmission'] = 'manual';
        }
        // Generate a safe, unique slug including transmission.
        $baseSlug = Str::slug($data['transmission'] . '-' . $data['name']);
        if (empty($baseSlug)) {
            $baseSlug = 'cat-' . Str::lower(Str::random(6));
        }
        $data['slug'] = $baseSlug;
        $data['is_active'] = $request->boolean('is_active');

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('car_categories', 'public');
            $data['image_path'] = $path;
        }

        CarCategory::updateOrCreate(['slug' => $data['slug']], $data);
        return back()->with('success', 'Category saved');
    }

    public function toggleCategoryActive(CarCategory $carCategory)
    {
        $carCategory->is_active = !$carCategory->is_active;
        $carCategory->save();
        return back()->with('success', 'Category status updated');
    }
}
