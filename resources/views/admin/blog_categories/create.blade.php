@extends('admin.layout.main')

@section('content')
<div class="container mt-4">
    <h2>Create Categories</h2>

    <form action="{{ route('blog-categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf


        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" id="title" class="form-control" required>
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
    document.getElementById('title').addEventListener('input', function () {
        let slug = this.value
            .toLowerCase()
            .replace(/[^a-z0-9 ]/g, '')
            .replace(/\s+/g, '-');
        document.getElementById('slug').value = slug;
    });
</script>
@endsection