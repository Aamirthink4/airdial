@extends('admin.layout.main')

@section('content')
<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" name="title" id="title" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="title">Page Type</label>
                            <select class="form-select" name="sub_menu" id="menu-type">
                                <option value="0">Only Menu</option>
                                <option value="1">Add Multiple Pages</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="slug">Slug</label>
                            <input type="text" name="slug" id="slug" class="form-control">
                        </div>
                        <div class="form-group menu-contents">
                            <label for="content">Content</label>
                            <textarea name="content"  class="form-control editor" rows="5"></textarea>
                        </div>
                        <div class="form-group menu-contents">
                            <label for="image">Image</label>
                            <input type="file" name="image" class="form-control" >
                        </div>
                        <!-- <div class="form-group menu-contents">
                            <label for="meta_title">Meta Title</label>
                            <input type="text" name="meta_title" id="meta_title" class="form-control">
                        </div>
                        <div class="form-group menu-contents">
                            <label for="meta_description">Meta Description</label>
                            <textarea name="meta_description" id="meta_description" class="form-control" rows="3"></textarea>
                        </div> -->
                        <div class="form-group ">
                            <label for="active">
                                <input type="checkbox" name="active" id="active" checked> Active
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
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


       // Get the menu type select element and menu contents
        const menuType = document.getElementById('menu-type');
        const menuContents = document.querySelectorAll('.menu-contents');

        // Function to toggle visibility based on menu type
        function toggleMenuContents() {
            if (menuType.value === '1') {
                // Hide menu contents
                menuContents.forEach(content => content.style.display = 'none');
            } else {
                // Show menu contents
                menuContents.forEach(content => content.style.display = 'block');
            }
        }

        // Add event listener to the menu type select element
        menuType.addEventListener('change', toggleMenuContents);

        // Initial toggle based on the default value
        toggleMenuContents();

</script>
@stop
