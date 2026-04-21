<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CategoryTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }
        
        $categories = Category::with('translations')->withCount('purchases')->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }
        
        return view('categories.create');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }
        
        $validated = $request->validate([
            'name_en' => 'required|string|max:255|unique:categories,name',
            'name_ar' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'color' => 'required|string|max:7'
        ]);
        
        // Create category with English name
        $category = Category::create([
            'name' => $validated['name_en'],
            'icon' => $validated['icon'],
            'color' => $validated['color'],
        ]);
        
        // Add Arabic translation
        CategoryTranslation::create([
            'category_id' => $category->id,
            'locale' => 'ar',
            'name' => $validated['name_ar'],
        ]);
        
        return redirect()->route('categories.index')->with('success', __('Category created successfully!'));
    }

    public function edit(Category $category)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }
        
        // Get translations
        $englishTranslation = $category->translations->where('locale', 'en')->first();
        $arabicTranslation = $category->translations->where('locale', 'ar')->first();
        
        return view('categories.edit', compact('category', 'englishTranslation', 'arabicTranslation'));
    }

    public function update(Request $request, Category $category)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }
        
        $validated = $request->validate([
            'name_en' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'name_ar' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'color' => 'required|string|max:7'
        ]);
        
        // Update category English name
        $category->update([
            'name' => $validated['name_en'],
            'icon' => $validated['icon'],
            'color' => $validated['color'],
        ]);
        
        // Update or create Arabic translation
        CategoryTranslation::updateOrCreate(
            ['category_id' => $category->id, 'locale' => 'ar'],
            ['name' => $validated['name_ar']]
        );
        
        return redirect()->route('categories.index')->with('success', __('Category updated successfully!'));
    }

    public function destroy(Category $category)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }
        
        if ($category->purchases()->count() > 0) {
            return redirect()->route('categories.index')->with('error', __('Cannot delete category with existing purchases!'));
        }
        
        // Delete translations first
        $category->translations()->delete();
        $category->delete();
        
        return redirect()->route('categories.index')->with('success', __('Category deleted successfully!'));
    }
}