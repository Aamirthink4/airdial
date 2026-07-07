<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    public function index()
    { 
        // return 'hello';
         $categories = BlogCategory::all();
        return view('admin.blog_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.blog_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);

        BlogCategory::create([
            'title' => $request->title,
            'status' => 1
        ]);

        return redirect()->route('blog-categories.index')->with('success', 'Category created');
    }

    public function edit(BlogCategory $blogCategory)
    {
        return view('admin.blog_categories.edit', compact('blogCategory'));
    }

    public function update(Request $request, BlogCategory $blogCategory)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);

        $blogCategory->update([
            'title' => $request->title,
            'status' => $request->has('status')
        ]);

        return redirect()->route('blog-categories.index')->with('success', 'Updated');
    }

    public function destroy(BlogCategory $blogCategory)
    {
        $blogCategory->delete();
        return redirect()->route('blog-categories.index')->with('success', 'Deleted');
    }
    public function toggleStatus(BlogCategory $blogCategory)
{
    $blogCategory->status = !$blogCategory->status;
    $blogCategory->save();

    return redirect()->route('blog-categories.index')
        ->with('success', 'Status updated');
}
}