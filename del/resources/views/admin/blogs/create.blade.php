@extends('admin.layout.main')

@section('content')
<div class="container mt-4">
    <h2>Create Blog</h2>

    <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="short_description">Short Description</label>
            <textarea name="short_description" class="form-control" rows="3" required></textarea>
        </div>

        <div class="form-group">
            <label for="content">Content</label>
            <textarea name="content" class="form-control editor" rows="5" required></textarea>
        </div>

        <div class="form-group">
            <label for="slug">Slug</label>
            <input type="text" name="slug" id="slug" class="form-control" required readonly>
        </div>

        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" name="image" class="form-control-file">
        </div>

        <!-- SEO Fields -->
        <h4>SEO Metadata</h4>

        <div class="form-group">
            <label for="meta_title">Meta Title</label>
            <input type="text" name="meta_title" class="form-control">
        </div>

        <div class="form-group">
            <label for="meta_description">Meta Description</label>
            <textarea name="meta_description" class="form-control" rows="2"></textarea>
        </div>

        <div class="form-group">
            <label for="keywords">Keywords</label>
            <input type="text" name="keywords" class="form-control">
        </div>

        <div class="form-group">
            <label for="schema">Schema</label>
            <textarea name="schema" class="form-control" rows="3"></textarea>
        </div>

        <div class="form-check">
            <input type="checkbox" name="active" class="form-check-input" id="active" checked>
            <label class="form-check-label" for="active">Active</label>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Create Blog</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('title').addEventListener('input', function () {
        var title = this.value;
        var slug = title.toLowerCase().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-');
        document.getElementById('slug').value = slug;
    });
</script>
@endsection
