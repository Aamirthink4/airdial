@extends('admin.layout.main')

@section('content')
<div class="container mt-4">
    <h2>Create Blog</h2>

    <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Category</label>
            <select name="blog_category_id" class="form-control" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->title }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Short Description</label>
            <textarea name="short_description" class="form-control" rows="3" required></textarea>
        </div>

        <div class="form-group">
            <label for="content">Content</label>
            <textarea name="content" class="form-control editor" rows="5" required></textarea>
        </div>
        <div class="form-group">
            <label>Publish Date</label>
            <input type="date" name="publish_date" class="form-control">
        </div>

        <div class="form-group">
            <label>Slug</label>
            <input type="text" name="slug" id="slug" class="form-control" readonly required>
        </div>

        <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <h4>SEO</h4>

        <div class="form-group">
            <label>Meta Title</label>
            <input type="text" name="meta_title" class="form-control">
        </div>

        <div class="form-group">
            <label>Meta Description</label>
            <textarea name="meta_description" class="form-control"></textarea>
        </div>

        <div class="form-group">
            <label>Keywords</label>
            <input type="text" name="keywords" class="form-control">
        </div>

        <div class="form-group">
            <label>Schema</label>
            <textarea name="schema" class="form-control"></textarea>
        </div>

        <div class="form-check">
            <input type="checkbox" name="active" class="form-check-input" checked>
            <label class="form-check-label">Active</label>
        </div>

        <button class="btn btn-primary mt-3">Create Blog</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('title').addEventListener('input', function() {
        let slug = this.value
            .toLowerCase()
            .replace(/[^a-z0-9 ]/g, '')
            .replace(/\s+/g, '-');
        document.getElementById('slug').value = slug;
    });
</script>
@endsection