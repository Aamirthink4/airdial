@extends('admin.layout.main')
@section('content')
<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('teams.create') }}" class="btn btn-primary mb-3">Add Team Member</a>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Team Type</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teams as $k=>$team)
                            <tr>
                                <td>{{ $k+1 }}</td>
                                <td><img src="{{ asset('storage/' . $team->image) }}" width="100" alt="team Image"></td>
                                <td>{{ $team->name }}</td>
                                <td>{{ $team->role }}</td>
                                <td>
                                @switch($team->type)
                                    @case(1)
                                        Management
                                        @break
                                    @case(2)
                                        Sales
                                        @break
                                    @default
                                        Technical
                                @endswitch
                                </td>
                                <td>{{ $team->active ? 'Active' : 'Inactive' }}</td>
                                <td class="td-action">
                                    <a href="{{ route('teams.edit', $team->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                    <form action="{{ route('teams.destroy', $team->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                    <!-- <form action="{{ route('teams.toggleActive', $team->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        <button type="submit" class="btn b  tn-secondary btn-sm">
                                            {{ $team->active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form> -->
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
