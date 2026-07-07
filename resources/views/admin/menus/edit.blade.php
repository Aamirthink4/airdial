@extends('admin.layout.main')
@section('content')
<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                    <form action="{{ route('menu.update', $page->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('post')
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ $page->title }}" required>
                        </div>


                        <div class="form-group">
                            <label for="title">Page Type</label>
                            <select class="form-select" name="sub_menu" id="menu-type">
                                <option value="0" {{ $page->sub_menu == 0 ? 'selected' : '' }}>Only Menu</option>
                                <option value="1" {{ $page->sub_menu == 1 ? 'selected' : '' }}>Add Multiple Pages</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="slug">Slug</label>
                            <input type="text" name="slug" id="slug" class="form-control" value="{{ $page->slug }}">
                        </div>
                        <div class="form-group menu-contents">
                            <label for="content">Content</label>
                            <textarea name="content"  class="form-control editor" rows="5">{!! $page->content !!}</textarea>
                        </div>
                        <div class="form-group menu-contents">
                            <label for="image">Image</label>
                            <input type="file" name="image" class="form-control">
                            <img src="{{ asset('storage/' . $page->image) }}" width="100" alt="Page Image">
                        </div>
                        <!-- <div class="form-group">
                            <label for="meta_title">Meta Title</label>
                            <input type="text" name="meta_title" id="meta_title" class="form-control" value="{{ $page->meta_title }}">
                        </div>
                        <div class="form-group">
                            <label for="meta_description">Meta Description</label>
                            <textarea name="meta_description" id="meta_description" class="form-control" rows="3">{{ $page->meta_description }}</textarea>
                        </div> -->
                        <div class="form-group">
                            <label for="active">
                                <input type="checkbox" name="active" id="active" {{ $page->active ? 'checked' : '' }}> Active
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const titleInput = document.getElementById('title');
        const slugInput = document.getElementById('slug');

        titleInput.addEventListener('input', function () {
            if (!slugInput.dataset.touched) {
                slugInput.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
            }
        });

        slugInput.addEventListener('input', function () {
            this.dataset.touched = true;
        });
    });


    const menuType = document.getElementById('menu-type');
    const menuContents = document.querySelectorAll('.menu-contents');
    
     function toggleMenuContents() {
            if (menuType.value === '1') {
                menuContents.forEach(content => content.style.display = 'none');
            } else {
                menuContents.forEach(content => content.style.display = 'block');
            }
        }

        menuType.addEventListener('change', toggleMenuContents);
        toggleMenuContents();
</script>
@stop
