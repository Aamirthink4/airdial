@extends('admin.layout.main')
@section('content')
<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('teams.update', $team->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                      
                        <div class="form-group">
                            <label for="title">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $team->name }}" required>
                        </div>

                        <div class="form-group ">
                            <label for="teamType">Select Team Type</label>
                            <select id="teamType" class="form-control" name="type">
                                <option value="1" {{$team->type==1 ?'selected':''}}>Management Team</option>
                                <option value="2" {{$team->type==2 ?'selected':''}}>Sales Team</option>
                                <option value="3" {{$team->type==3 ?'selected':''}}>Technical Team</option>        
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="role">Role</label>
                            <input type="text" name="role" class="form-control" value="{{ $team->role }}">
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <input type="text" name="description" class="form-control" value="{{ $team->description }}">
                        </div>
                       
                        <div class="form-group">
                            <label for="image">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <img src="{{ asset('storage/' . $team->image) }}" width="100" alt="team Image">
                        </div>

                        <div class="form-group">
                            <label for="active">
                                <input type="checkbox" name="active" {{ $team->active ? 'checked' : '' }}> Active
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
