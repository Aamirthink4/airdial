@extends('admin.layout.main')
@section('content')
<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('banners.create') }}" class="btn btn-primary mb-3">Add Banner</a>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($banners as $banner)
                            <tr>
                                <td>{{ $banner->id }}</td>
                                <td>{{ $banner->title }}</td>
                                <td><img src="{{ asset('storage/' . $banner->image) }}" width="100" alt="Banner Image"></td>
                                <td>{{ $banner->active ? 'Active' : 'Inactive' }}</td>
                                <td>{{ $banner->priority }}</td>
                                <td class="td-action">
                                    <a href="{{ route('banners.edit', $banner->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                    <form action="{{ route('banners.destroy', $banner->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                    <form action="{{ route('banners.toggleActive', $banner->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary btn-sm">
                                            {{ $banner->active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
