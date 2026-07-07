@extends('admin.layout.main')
@section('content')
<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('pages.create') }}" class="btn btn-primary mb-3">Create New Page</a>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Under</th>
                                <th>Slug</th>
                                <th>Active</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pages as $page)
                            @php
                                $menuName = $page->menu_id 
                                    ? App\Models\Menu::where('id', $page->menu_id)->value('title') 
                                    : '';
                            @endphp
                            <tr>
                                <td>{{ $page->title }}</td>
                                <td>{{ $menuName }}</td>
                                <td>{{ $page->slug }}</td>
                                <td>{{ $page->active ? 'Yes' : 'No' }}</td>
                                <td class="td-action">
                                    <a href="{{ route('pages.edit', $page->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                    <form action="{{ route('pages.destroy', $page->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                    <form action="{{ route('pages.toggleActive', $page->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary btn-sm">{{ $page->active ? 'Deactivate' : 'Activate' }}</button>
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
