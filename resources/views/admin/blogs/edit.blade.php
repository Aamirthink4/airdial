@extends('admin.layout.main')

@section('content')
<div class="container mt-4">
    <h2>Edit Blog</h2>

    <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Category</label>
            <select name="blog_category_id" class="form-control" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ $blog->blog_category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->title }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $blog->title }}" required>
        </div>

        <div class="form-group">
            <label for="short_description">Short Description</label>
            <textarea name="short_description" class="form-control" rows="3" required>{{ $blog->short_description }}</textarea>
        </div>

        <div class="form-group">
            <label for="content">Content</label>
            <textarea name="content" class="form-control editor" rows="5" required>{{ $blog->content }}</textarea>
        </div>
        <div class="form-group">
            <label>Publish Date</label>
            <input type="date" name="publish_date"
                class="form-control"
                value="{{ $blog->publish_date }}">
        </div>

        <div class="form-group">
            <label for="slug">Slug</label>
            <input type="text" name="slug" id="slug" class="form-control" value="{{ $blog->slug }}" required readonly>
        </div>

        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" name="image" class="form-control-file">
            @if($blog->image)

            <img src="{{ asset($blog->image) }}" width="100">

            @endif
        </div>

        <!-- SEO Fields -->
        <h4>SEO Metadata</h4>

        <div class="form-group">
            <label for="meta_title">Meta Title</label>
            <input type="text" name="meta_title" class="form-control" value="{{ $blog->meta_title }}">
        </div>

        <div class="form-group">
            <label for="meta_description">Meta Description</label>
            <textarea name="meta_description" class="form-control" rows="2">{{ $blog->meta_description }}</textarea>
        </div>

        <div class="form-group">
            <label for="keywords">Keywords</label>
            <input type="text" name="keywords" class="form-control" value="{{ $blog->keywords }}">
        </div>

        <div class="form-group">
            <label for="schema">Schema</label>
            <textarea name="schema" class="form-control" rows="3">{{ $blog->schema }}</textarea>
        </div>

        <div class="form-check">
            <input type="checkbox" name="active" class="form-check-input" id="active" {{ $blog->active ? 'checked' : '' }}>
            <label class="form-check-label" for="active">Active</label>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Update Blog</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('title').addEventListener('input', function() {
        var title = this.value;
        var slug = title.toLowerCase().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-');
        document.getElementById('slug').value = slug;
    });
</script>
@endsection