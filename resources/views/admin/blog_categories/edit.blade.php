@extends('admin.layout.main')

@section('content')
<div class="container mt-4">
    <h2>Edit Blog Category</h2>

    <form action="{{ route('blog-categories.update', $blogCategory->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Title --}}
        <div class="form-group">
            <label>Title</label>
            <input type="text" 
                   name="title" 
                   id="title" 
                   class="form-control" 
                   value="{{ $blogCategory->title }}" 
                   required>
        </div>

        {{-- Status --}}
        <div class="form-check">
            <input type="checkbox" 
                   name="status" 
                   class="form-check-input" 
                   id="status"
                   {{ $blogCategory->status ? 'checked' : '' }}>
            <label class="form-check-label" for="status">Active</label>
        </div>

        <button type="submit" class="btn btn-primary mt-3">
            Update Category
        </button>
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