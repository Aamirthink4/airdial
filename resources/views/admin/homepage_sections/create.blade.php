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
                    <form action="{{ route('homepage_sections.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="type">Section Type</label>
                            <select name="type" class="form-control" id="type" required>
                                <option value="Slider" >Slider</option>
                                <option value="Сustom Software Solutions" >Сustom Software Solutions</option>
                                <option value="About Us" >About Us</option>
                                <option value="Our Technology Stack" >Our Technology Stack</option>
                                <option value="Our Development Process" >Our Development Process</option>
                                <option value="Your Benefits with Us" >Your Benefits with Us</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="heading">Heading</label>
                            <input type="text" name="heading" class="form-control" required>
                        </div>
                       
                     
                        <div class="form-group" id="content_group" >
                            <label for="content">Content</label>
                            <textarea name="content" id="editor" class="form-control editor" rows="5"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="image">Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                       
                        <div class="form-group">
                            <label for="active">
                                <input type="checkbox" name="active" checked> Active
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('scripts')


<script>
    

    document.addEventListener('DOMContentLoaded', function () {
        const typeSelect = document.getElementById('type');
        const numberOfSlidesGroup = document.getElementById('number_of_slides_group');
        const slidesGroup = document.getElementById('slides_group');
        const contentGroup = document.getElementById('content_group');
        const addSlideButton = document.getElementById('add_slide');
        const slidesContainer = document.getElementById('slides_container');
        
        typeSelect.addEventListener('change', function () {
            const type = this.value;
            if (type === 'slider') {
                numberOfSlidesGroup.style.display = 'block';
                slidesGroup.style.display = 'block';
                contentGroup.style.display = 'none';
                enableInputs(slidesContainer);
            } else {
                numberOfSlidesGroup.style.display = 'none';
                slidesGroup.style.display = 'none';
                contentGroup.style.display = 'block';
                disableInputs(slidesContainer);
            }
        });

        addSlideButton.addEventListener('click', function () {
            const index = slidesContainer.children.length;
            const slideHtml = `
                <div class="slide">
                    <input type="file" name="slides[${index}][image]" class="form-control mb-2" required>
                    <input type="text" name="slides[${index}][title]" class="form-control mb-2" placeholder="Title (Optional)">
                </div>
            `;
            slidesContainer.insertAdjacentHTML('beforeend', slideHtml);
        });

        function disableInputs(container) {
            const inputs = container.querySelectorAll('input');
            inputs.forEach(input => {
                input.disabled = true;
            });
        }

        function enableInputs(container) {
            const inputs = container.querySelectorAll('input');
            inputs.forEach(input => {
                input.disabled = false;
            });
        }
        
        // Trigger change event to set the initial state
        typeSelect.dispatchEvent(new Event('change'));
    });
</script>
@stop