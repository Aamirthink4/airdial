@extends('admin.layout.main')
@section('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
@stop
@section('content')
<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('homepage_sections.update', $homepageSection->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="type">Section Type</label>
                            <select name="type" class="form-control" id="type" required>
                                <option value="Slider" {{ $homepageSection->type == 'Slider' ? 'selected' : '' }}>Slider</option>
                                <option value="Сustom Software Solutions" {{ $homepageSection->type == 'Сustom Software Solutions' ? 'selected' : '' }}>Сustom Software Solutions</option>
                                <option value="About Us" {{ $homepageSection->type == 'About Us' ? 'selected' : '' }}>About Us</option>
                                <option value="Our Technology Stack" {{ $homepageSection->type == 'Our Technology Stack' ? 'selected' : '' }}>Our Technology Stack</option>
                                <option value="Our Development Process" {{ $homepageSection->type == 'Our Development Process' ? 'selected' : '' }}>Our Development Process</option>
                                <option value="Your Benefits with Us" {{ $homepageSection->type == 'Your Benefits with Us' ? 'selected' : '' }}>Your Benefits with Us</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="heading">Heading</label>
                            <input type="text" name="heading" class="form-control" value="{{ $homepageSection->heading }}" required>
                        </div>
                       
                        <div class="form-group" id="content_group" >
                            <label for="content">Content</label>
                            <textarea name="content" class="editor">{!! old('content', $homepageSection->content) !!}</textarea>
                        </div>

                         <div class="form-group">
                            <label for="image">Image</label>
                            <input type="file" name="image" class="form-control">
                            <img src="{{ asset($homepageSection->image) }}" width="100" alt="Page Image">
                        </div>
                       
                        <!-- <div class="form-group">
                            <label for="active">Priority</label>
                            <input type="number" name="priority" value="{{$homepageSection->priority}}" class="form-control">
                        </div> -->
                        <div class="form-group">
                            <label for="active">
                                <input type="checkbox" name="active" {{ $homepageSection->active ? 'checked' : '' }}> Active
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.ckeditor.com/4.14.0/full-all/ckeditor.js"></script>
@stop
@section('scripts')
<script>

</script>
@stop