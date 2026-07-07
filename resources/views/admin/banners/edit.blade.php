@extends('admin.layout.main')
@section('content')
<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ $banner->title }}" required>
                        </div>
                        <div class="form-group">
                            <label for="image">Image</label>
                            <input type="file" name="image" class="form-control">
                            <img src="{{ asset('storage/' . $banner->image) }}" width="100" alt="Banner Image">
                        </div>
                        <div class="form-group">
                            <label for="priority">Priority</label>
                            <input type="number" name="priority" class="form-control" value="{{ $banner->priority }}" required>
                        </div>
                        <div class="form-group">
                            <label for="active">
                                <input type="checkbox" name="active" {{ $banner->active ? 'checked' : '' }}> Active
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
