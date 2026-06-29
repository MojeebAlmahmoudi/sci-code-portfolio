<?php

namespace App\Features\Blog\Controllers;

use App\Features\Blog\Models\BlogPost;
use App\Features\Blog\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    public function index(): Response
    {
        $posts = BlogPost::with('category')->latest('created_at')->get();
        return Inertia::render('Blog/Posts/Index', [
            'posts' => $posts
        ]);
    }

    public function create(): Response
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return Inertia::render('Blog/Posts/Create', [
            'categories' => $categories
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_posts,slug',
            'category_id' => 'nullable|exists:categories,id',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
            'is_featured' => 'required|boolean',
            'published_at' => 'nullable|date',
            'image' => 'nullable|string',
        ]);
        
        BlogPost::create($validated);
        return redirect()->route('admin.blog.index')->with('success', 'Blog post created successfully.');
    }

    public function edit(BlogPost $blog): Response
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return Inertia::render('Blog/Posts/Edit', [
            'post' => $blog,
            'categories' => $categories
        ]);
    }

    public function update(Request $request, BlogPost $blog): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_posts,slug,' . $blog->id,
            'category_id' => 'nullable|exists:categories,id',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
            'is_featured' => 'required|boolean',
            'published_at' => 'nullable|date',
            'image' => 'nullable|string',
        ]);

        $blog->update($validated);
        return redirect()->route('admin.blog.index')->with('success', 'Blog post updated successfully.');
    }

    public function destroy(BlogPost $blog): RedirectResponse
    {
        $blog->delete();
        return redirect()->route('admin.blog.index')->with('success', 'Blog post deleted successfully.');
    }
    
    public function toggle(BlogPost $blog): RedirectResponse
    {
        $blog->toggleStatus();
        return redirect()->back()->with('success', 'Blog post status toggled.');
    }
}
