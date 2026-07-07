@extends('admin.layout.main')

@section('content')
<div class="container mt-4">

    <a href="{{ route('blogs.create') }}" class="btn btn-primary mb-3">Add New Blog</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Publish Date</th>
                <th>Image</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($blogs as $blog)
            <tr>
                <td>{{ $blog->title }}</td>
                <td>{{ $blog->publish_date }}</td>
                <td>
                    @if($blog->image)
                    <img src="{{ asset($blog->image) }}" width="80" height="60" style="object-fit:cover;">
                    @else
                    No Image
                    @endif
                </td>
                <td>{{ $blog->active ? 'Active' : 'Inactive' }}</td>
                <td>
                    <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                    <form action="{{ route('blogs.toggleActive', $blog->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">{{ $blog->active ? 'Deactivate' : 'Activate' }}</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection