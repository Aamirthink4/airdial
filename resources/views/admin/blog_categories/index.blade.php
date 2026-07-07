@extends('admin.layout.main')

@section('content')
<div class="container mt-4">
    

    <a href="{{ route('blog-categories.create') }}" class="btn btn-primary mb-3">
        Add New Category
    </a>


    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
                <tr>
                    <td>{{ $category->title }}</td>
                    <td>{{ $category->status ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a href="{{ route('blog-categories.edit', $category->id) }}" 
                           class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('blog-categories.destroy', $category->id) }}" 
                              method="POST" 
                              style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>

                        <form action="{{ route('blog-categories.toggleStatus', $category->id) }}" 
                              method="POST" 
                              style="display:inline-block;">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-sm">
                                {{ $category->status ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection