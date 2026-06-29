<?php

namespace App\Features\Blog\Controllers;

use App\Features\Blog\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function index(): Response
    {
        $categories = Category::orderBy('sort_order')->get();
        return Inertia::render('Blog/Categories/Index', [
            'categories' => $categories
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
            'sort_order' => 'required|integer',
            'is_active' => 'required|boolean',
        ]);
        
        Category::create($validated);
        return redirect()->back()->with('success', 'Category added successfully.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'sort_order' => 'required|integer',
            'is_active' => 'required|boolean',
        ]);

        $category->update($validated);
        return redirect()->back()->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();
        return redirect()->back()->with('success', 'Category deleted successfully.');
    }
    
    public function toggle(Category $category): RedirectResponse
    {
        $category->update(['is_active' => !$category->is_active]);
        return redirect()->back()->with('success', 'Category visibility toggled.');
    }
}
