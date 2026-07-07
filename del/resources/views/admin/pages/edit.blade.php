@extends('admin.layout.main')
@section('content')
<style>
    .cke_notifications_area {
        display: none;
    }

    .cke_dialog_ui_input_file {
        height: 89px;
    }

    a.cke_dialog_ui_button {
        margin: 65px 11px 10px;
    }
</style>
<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('pages.update', $page->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ $page->title }}" required>
                        </div>


                        <div class="form-group">
                            <label for="title">Under Menu</label>
                            <select name="menu_id" id="" class="form-control">
                                @if($menus)
                                @foreach($menus as $menu)
                                <option value="{{$menu->id}}" {{$menu->id == $page->menu_id ? 'selected' : ''}}>{{$menu->title}}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="slug">Slug</label>
                            <input type="text" name="slug" id="slug" class="form-control" value="{{ $page->slug }}">
                        </div>


                        <div class="form-group">
                            <label for="image">Banner Image</label>
                            <input type="file" name="image" class="form-control">
                            <img src="{{ asset('storage/' . $page->image) }}" width="100" alt="Page Image">
                        </div>

                        <div class="form-group">
                            <label for="image">Top Image</label>
                            <input type="file" name="top_image" class="form-control">
                            <img src="{{ asset('storage/' . $page->top_image) }}" width="100" alt="Page Image">
                        </div>

                        <div class="form-group">
                            <label for="image">Bottom Image 1</label>
                            <input type="file" name="bottom_image1" class="form-control">
                            <img src="{{ asset('storage/' . $page->bottom_image1) }}" width="100" alt="Page Image">
                        </div>

                        <div class="form-group">
                            <label for="image">Bottom Image 2</label>
                            <input type="file" name="bottom_image2" class="form-control">
                            <img src="{{ asset('storage/' . $page->bottom_image2) }}" width="100" alt="Page Image">
                        </div>


                        <div class="form-group">
                            <label for="content">Content</label>
                            <textarea name="content" class="form-control" rows="5">{!! $page->content !!}</textarea>
                        </div>


                        <div class="form-group">
                            <label for="meta_title">Meta Title</label>
                            <input type="text" name="meta_title" id="meta_title" class="form-control" value="{{ $page->meta_title }}">
                        </div>
                        <div class="form-group">
                            <label for="meta_description">Meta Description</label>
                            <textarea name="meta_description" id="meta_description" class="form-control" rows="3">{{ $page->meta_description }}</textarea>
                        </div>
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
    const toolbarOptions = [
        ['bold', 'italic', 'underline', 'strike'], // toggled buttons
        ['blockquote', 'code-block'],
        ['link', 'image', 'video', 'formula'],

        [{
            'header': 1
        }, {
            'header': 2
        }], // custom button values
        [{
            'list': 'ordered'
        }, {
            'list': 'bullet'
        }, {
            'list': 'check'
        }],
        [{
            'script': 'sub'
        }, {
            'script': 'super'
        }], // superscript/subscript
        [{
            'indent': '-1'
        }, {
            'indent': '+1'
        }], // outdent/indent
        [{
            'direction': 'rtl'
        }], // text direction

        [{
            'size': ['small', false, 'large', 'huge']
        }], // custom dropdown
        [{
            'header': [1, 2, 3, 4, 5, 6, false]
        }],

        [{
            'color': []
        }, {
            'background': []
        }], // dropdown with defaults from theme
        [{
            'font': []
        }],
        [{
            'align': []
        }],

        ['clean'] // remove formatting button
    ];

    const quill = new Quill('#editor', {
        modules: {
            toolbar: toolbarOptions
        },
        theme: 'snow'
    });


    document.addEventListener('DOMContentLoaded', function() {
        const titleInput = document.getElementById('title');
        const slugInput = document.getElementById('slug');

        titleInput.addEventListener('input', function() {
            if (!slugInput.dataset.touched) {
                slugInput.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
            }
        });

        slugInput.addEventListener('input', function() {
            this.dataset.touched = true;
        });
    });
</script>

<script src="https://cdn.ckeditor.com/4.14.0/full-all/ckeditor.js"></script>
<script>
    CKEDITOR.replace('content', {
        extraPlugins: 'uploadimage',
        filebrowserUploadUrl: "{{ route('image.upload', ['_token' => csrf_token()]) }}",
        filebrowserUploadMethod: 'form',
        on: {
            fileUploadResponse: function(evt) {
                const response = evt.data.responseData;

                // Display response in a toast message
                alert('Image uploaded successfully! URL: ' + response.url);

                // Optionally log the response for debugging
                console.log('Upload Response:', response);
            }
        }
    });
</script>
@stop