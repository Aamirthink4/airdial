@extends('admin.layout.main')
@section('content')

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <!-- Top Navigation Menu -->
                    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4 shadow-sm">
                        <div class="container-fluid">
                            <!-- <a class="navbar-brand" href="#">Homepage Admin</a> -->
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarNav">
                                <ul class="navbar-nav">
                                    <li class="nav-item">
                                        <a class="nav-link active" href="#sliderForm">Slider</a>
                                    </li>
                                   
                                    <li class="nav-item">
                                        <a class="nav-link" href="#customSoftwareForm">Custom Software Solutions</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#technologyForm">Our Technology</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#developmentProcessForm">Our Development Process</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#benefitsForm">Benefits with Us</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </nav>

                    <!-- Accordion for Sections -->
                    <div class="accordion" id="adminSections">
                        <!-- Slider Section -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingSlider">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#sliderForm" aria-expanded="true" aria-controls="sliderForm">
                                    Manage Slider
                                </button>
                            </h2>
                            <div id="sliderForm" class="accordion-collapse collapse show" aria-labelledby="headingSlider" data-bs-parent="#adminSections">
                                <div class="accordion-body">
                                    <form action="{{route('home.content.store')}}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="type" value="slider">
                                        <div id="slider-items">
                                            <div class="slider-item border rounded p-3 mb-3">
                                                <div class="mb-3">
                                                    <label for="extra_titles[]" class="form-label">Heading</label>
                                                    <input type="text" name="extra_titles[]" class="form-control" placeholder="Enter slider heading" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="titles[]" class="form-label">Title</label>
                                                    <input type="text" name="titles[]" class="form-control" placeholder="Enter slider title" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="descriptions[]" class="form-label">Description</label>
                                                    <textarea name="descriptions[]" class="form-control" rows="3" placeholder="Enter slider description" required></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="images[]" class="form-label">Image</label>
                                                    <input type="file" name="images[]" class="form-control" accept="image/*" required>
                                                </div>
                                                <button type="button" class="btn btn-danger remove-slider-item">-</button>
                                            </div>
                                        </div>
                                        <button type="button" id="add-slider-item" class="btn btn-primary">+</button>
                                        <button type="submit" class="btn btn-success">Save</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Custom Software Solutions Section -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingCustomSoftware">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#customSoftwareForm" aria-expanded="false" aria-controls="customSoftwareForm">
                                    Manage Custom Software Solutions
                                </button>
                            </h2>
                            <div id="customSoftwareForm" class="accordion-collapse collapse" aria-labelledby="headingCustomSoftware" data-bs-parent="#adminSections">
                                <div class="accordion-body">
                                    <form action="/admin/custom-software/store" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="custom-software-item border rounded p-3 mb-3">
                                             <!-- Non-Repeated Inputs (Fixed) -->
                                             <div class="mb-3">
                                                    <label for="fixed_title" class="form-label">Main Title</label>
                                                    <input type="text" name="fixed_title" class="form-control" placeholder="Enter fixed title" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="fixed_description" class="form-label">Main Description</label>
                                                    <textarea name="fixed_description" class="form-control" rows="3" placeholder="Enter fixed description" required></textarea>
                                                </div>
                                                <div id="custom-software-items">
                                                
                                                <div class="mb-3">
                                                    <label for="custom_software_title[]" class="form-label">Title</label>
                                                    <input type="text" name="custom_software_title[]" class="form-control" placeholder="Enter solution title" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="custom_software_description[]" class="form-label">Description</label>
                                                    <textarea name="custom_software_description[]" class="form-control" rows="3" placeholder="Enter solution description" required></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="custom_software_image[]" class="form-label">Image</label>
                                                    <input type="file" name="custom_software_image[]" class="form-control" accept="image/*" required>
                                                </div>
                                                <button type="button" class="btn btn-danger remove-custom-software-item">-</button>
                                            </div>
                                        </div>
                                        <button type="button" id="add-custom-software-item" class="btn btn-primary">+</button>
                                        <button type="submit" class="btn btn-success">Save</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Our Technology Section -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTechnology">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#technologyForm" aria-expanded="false" aria-controls="technologyForm">
                                    Manage Our Technology
                                </button>
                            </h2>
                            <div id="technologyForm" class="accordion-collapse collapse" aria-labelledby="headingTechnology" data-bs-parent="#adminSections">
                                <div class="accordion-body">
                                    <form action="/admin/technology/store" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="technology-item border rounded p-3 mb-3">
                                             <!-- Non-Repeated Inputs (Fixed) -->
                                             <div class="mb-3">
                                                    <label for="fixed_title" class="form-label">Main Title</label>
                                                    <input type="text" name="fixed_title" class="form-control" placeholder="Enter fixed title" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="fixed_description" class="form-label">Main Description</label>
                                                    <textarea name="fixed_description" class="form-control" rows="3" placeholder="Enter fixed description" required></textarea>
                                                </div>
                                               <div id="technology-items">
                                                
                                                <div class="mb-3">
                                                    <label for="technology_title[]" class="form-label">Title</label>
                                                    <input type="text" name="technology_title[]" class="form-control" placeholder="Enter technology title" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="technology_image[]" class="form-label">Image</label>
                                                    <input type="file" name="technology_image[]" class="form-control" accept="image/*" required>
                                                </div>
                                                <button type="button" class="btn btn-danger remove-technology-item">-</button>
                                            </div>
                                        </div>
                                        <button type="button" id="add-technology-item" class="btn btn-primary">+</button>
                                        <button type="submit" class="btn btn-success">Save</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Our Development Process Section -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingDevelopmentProcess">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#developmentProcessForm" aria-expanded="false" aria-controls="developmentProcessForm">
                                    Manage Our Development Process
                                </button>
                            </h2>
                            <div id="developmentProcessForm" class="accordion-collapse collapse" aria-labelledby="headingDevelopmentProcess" data-bs-parent="#adminSections">
                                <div class="accordion-body">
                                    <form action="/admin/development-process/store" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="development-process-item border rounded p-3 mb-3">
                                                <!-- Non-Repeated Inputs (Fixed) -->
                                                <div class="mb-3">
                                                    <label for="fixed_title" class="form-label">Main Title</label>
                                                    <input type="text" name="fixed_title" class="form-control" placeholder="Enter fixed title" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="fixed_description" class="form-label">Main Description</label>
                                                    <textarea name="fixed_description" class="form-control" rows="3" placeholder="Enter fixed description" required></textarea>
                                                </div>
                                                <div id="development-process-items">
                                                    <div class="development-process-item border rounded p-3 mb-3">
                                                        <div class="mb-3">
                                                            <label for="development_process_title[]" class="form-label">Title</label>
                                                            <input type="text" name="development_process_title[]" class="form-control" placeholder="Enter process step title" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="development_process_description[]" class="form-label">Description</label>
                                                            <textarea name="development_process_description[]" class="form-control" rows="3" placeholder="Enter process step description" required></textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="development_process_image[]" class="form-label">Image</label>
                                                            <input type="file" name="development_process_image[]" class="form-control" accept="image/*" required>
                                                        </div>
                                                        <button type="button" class="btn btn-danger remove-development-process-item">-</button>
                                                    </div>
                                                </div>

                                                <!-- Add New Process Step Button -->
                                            </div>
                                            
                                            <button type="button" id="add-development-process-item" class="btn btn-primary mb-3">+</button>
                                            <button type="submit" class="btn btn-success">Save</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Benefits with Us Section -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingBenefits">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#benefitsForm" aria-expanded="false" aria-controls="benefitsForm">
                                    Manage Benefits with Us
                                </button>
                            </h2>
                            <div id="benefitsForm" class="accordion-collapse collapse" aria-labelledby="headingBenefits" data-bs-parent="#adminSections">
                                <div class="accordion-body">
                                    <form action="/admin/benefits/store" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="benefits-item border rounded p-3 mb-3">
                                            <!-- Non-Repeated Inputs (Fixed) -->
                                            <div class="mb-3">
                                                <label for="fixed_title" class="form-label">Main Title</label>
                                                <input type="text" name="fixed_title" class="form-control" placeholder="Enter fixed title" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="fixed_description" class="form-label">Main Description</label>
                                                <textarea name="fixed_description" class="form-control" rows="3" placeholder="Enter fixed description" required></textarea>
                                            </div>
                                            <div id="benefits-items">
                                                
                                                <div class="mb-3">
                                                    <label for="benefits_title[]" class="form-label">Title</label>
                                                    <input type="text" name="benefits_title[]" class="form-control" placeholder="Enter benefit title" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="benefits_description[]" class="form-label">Description</label>
                                                    <textarea name="benefits_description[]" class="form-control" rows="3" placeholder="Enter benefit description" required></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="benefits_image[]" class="form-label">Image</label>
                                                    <input type="file" name="benefits_image[]" class="form-control" accept="image/*" required>
                                                </div>
                                                <button type="button" class="btn btn-danger remove-benefits-item">-</button>
                                            </div>
                                        </div>
                                        <button type="button" id="add-benefits-item" class="btn btn-primary">+</button>
                                        <button type="submit" class="btn btn-success">Save</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        // Handle navigation clicks to open corresponding accordion sections
        $('.nav-link').click(function (e) {
            e.preventDefault();

            const targetId = $(this).attr('href').replace('#', '');
            const targetAccordion = $('#' + targetId);

            // Scroll to the accordion section
            $('html, body').animate({
                scrollTop: targetAccordion.offset().top - 70 // Adjust offset as needed
            }, 500);

            // Open the accordion section
            if (!targetAccordion.hasClass('show')) {
                targetAccordion.collapse('show');
            }
        });

        // Add dynamic slider item
        $('#add-slider-item').click(function () {
            const sliderItem = `
                <div class="slider-item border rounded p-3 mb-3">
                    <div class="mb-3">
                        <label for="extra_titles[]" class="form-label">Heading</label>
                        <input type="text" name="extra_titles[]" class="form-control" placeholder="Enter slider heading" required>
                    </div>
                    <div class="mb-3">
                        <label for="slider_title[]" class="form-label">Title</label>
                        <input type="text" name="slider_title[]" class="form-control" placeholder="Enter slider title" required>
                    </div>
                    <div class="mb-3">
                        <label for="slider_description[]" class="form-label">Description</label>
                        <textarea name="slider_description[]" class="form-control" rows="3" placeholder="Enter slider description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="slider_image[]" class="form-label">Image</label>
                        <input type="file" name="slider_image[]" class="form-control" accept="image/*" required>
                    </div>
                    <button type="button" class="btn btn-danger remove-slider-item">-</button>
                </div>
            `;
            $('#slider-items').append(sliderItem);
        });

        // Remove dynamic slider item
        $(document).on('click', '.remove-slider-item', function () {
            $(this).closest('.slider-item').remove();
        });

        // Add dynamic custom software item
        $('#add-custom-software-item').click(function () {
            const customSoftwareItem = `
                <div class="custom-software-item border rounded p-3 mb-3">
                    <div class="mb-3">
                        <label for="custom_software_title[]" class="form-label">Title</label>
                        <input type="text" name="custom_software_title[]" class="form-control" placeholder="Enter solution title" required>
                    </div>
                    <div class="mb-3">
                        <label for="custom_software_description[]" class="form-label">Description</label>
                        <textarea name="custom_software_description[]" class="form-control" rows="3" placeholder="Enter solution description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="custom_software_image[]" class="form-label">Image</label>
                        <input type="file" name="custom_software_image[]" class="form-control" accept="image/*" required>
                    </div>
                    <button type="button" class="btn btn-danger remove-custom-software-item">-</button>
                </div>
            `;
            $('#custom-software-items').append(customSoftwareItem);
        });

        // Remove dynamic custom software item
        $(document).on('click', '.remove-custom-software-item', function () {
            $(this).closest('.custom-software-item').remove();
        });

        // Add dynamic technology item
        $('#add-technology-item').click(function () {
            const technologyItem = `
                <div class="technology-item border rounded p-3 mb-3">
                    
                    <div class="mb-3">
                        <label for="technology_title[]" class="form-label">Title</label>
                        <input type="text" name="technology_title[]" class="form-control" placeholder="Enter technology title" required>
                    </div>
                    <div class="mb-3">
                        <label for="technology_image[]" class="form-label">Image</label>
                        <input type="file" name="technology_image[]" class="form-control" accept="image/*" required>
                    </div>
                    <button type="button" class="btn btn-danger remove-technology-item">-</button>
                </div>
            `;
            $('#technology-items').append(technologyItem);
        });

        // Remove dynamic technology item
        $(document).on('click', '.remove-technology-item', function () {
            $(this).closest('.technology-item').remove();
        });

        // Add dynamic development process item
        $('#add-development-process-item').click(function () {
            const developmentProcessItem = `
                <div class="development-process-item border rounded p-3 mb-3">
                    
                    <div class="mb-3">
                        <label for="development_process_title[]" class="form-label">Title</label>
                        <input type="text" name="development_process_title[]" class="form-control" placeholder="Enter process step title" required>
                    </div>
                    <div class="mb-3">
                        <label for="development_process_description[]" class="form-label">Description</label>
                        <textarea name="development_process_description[]" class="form-control" rows="3" placeholder="Enter process step description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="development_process_image[]" class="form-label">Image</label>
                        <input type="file" name="development_process_image[]" class="form-control" accept="image/*" required>
                    </div>
                    <button type="button" class="btn btn-danger remove-development-process-item">-</button>
                </div>
            `;
            $('#development-process-items').append(developmentProcessItem);
        });

        // Remove dynamic development process item
        $(document).on('click', '.remove-development-process-item', function () {
            $(this).closest('.development-process-item').remove();
        });

        // Add dynamic benefits item
        $('#add-benefits-item').click(function () {
            const benefitsItem = `
                <div class="benefits-item border rounded p-3 mb-3">
                    
                    <div class="mb-3">
                        <label for="benefits_title[]" class="form-label">Title</label>
                        <input type="text" name="benefits_title[]" class="form-control" placeholder="Enter benefit title" required>
                    </div>
                    <div class="mb-3">
                        <label for="benefits_description[]" class="form-label">Description</label>
                        <textarea name="benefits_description[]" class="form-control" rows="3" placeholder="Enter benefit description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="benefits_image[]" class="form-label">Image</label>
                        <input type="file" name="benefits_image[]" class="form-control" accept="image/*" required>
                    </div>
                    <button type="button" class="btn btn-danger remove-benefits-item">-</button>
                </div>
            `;
            $('#benefits-items').append(benefitsItem);
        });

        // Remove dynamic benefits item
        $(document).on('click', '.remove-benefits-item', function () {
            $(this).closest('.benefits-item').remove();
        });
    });
</script>

@endsection
