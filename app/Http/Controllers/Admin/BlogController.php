<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::all();
        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        $categories = BlogCategory::where('status', 1)->get();
        return view('admin.blogs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'blog_category_id' => 'required|integer',
            'publish_date' => 'nullable|date',
            'title' => 'required|string|max:255',
            'short_description' => 'required|string',
            'content' => 'required|string',
            'slug' => 'required|unique:blogs,slug',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/blogs'), $fileName);

            $imagePath = 'storage/blogs/' . $fileName;
        }

        Blog::create([
            'blog_category_id' => (int) $request->blog_category_id,
            'publish_date' => $request->publish_date,
            'title' => $request->title,
            'short_description' => $request->short_description,
            'content' => $request->content,
            'slug' => $request->slug,
            'image' => $imagePath,

            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'keywords' => $request->keywords,
            'schema' => $request->schema,

            'active' => $request->has('active') ? 1 : 0,
        ]);

        return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
    }


    public function edit(Blog $blog)
    {
        $categories = BlogCategory::where('status', 1)->get();
        return view('admin.blogs.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'blog_category_id' => 'required|integer',
            'publish_date' => 'nullable|date',
            'title' => 'required|string|max:255',
            'short_description' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'slug' => 'required|unique:blogs,slug,' . $blog->id,
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'keywords' => 'nullable|string|max:500',
            'schema' => 'nullable|string',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $imagePath = $request->file('image')->store('blogs', 'public');
            $blog->update(['image' => $imagePath]);
        }

        $data = $request->only([
            'blog_category_id',
            'title',
            'short_description',
            'content',
            'publish_date',
            'image',
            'slug',
            'meta_title',
            'meta_description',
            'keywords',
            'schema',
            'active'
        ]);

        $data['active'] = $request->has('active');

        $blog->update($data);

        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully.');
    }

    public function destroy(Blog $blog)
    {
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }
        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully.');
    }

    public function toggleActive(Blog $blog)
    {
        $blog->active = !$blog->active;
        $blog->save();

        return redirect()->route('blogs.index')->with('success', 'Blog status updated.');
    }
}
