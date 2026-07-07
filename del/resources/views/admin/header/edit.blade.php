@extends('admin.layout.main')
@section('content')
<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('header.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="logo">Logo</label>
                            <input type="file" name="logo" id="logo" class="form-control">
                            @if(isset($settings['logo']))
                                <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo" width="100">
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="brand_name">Brand Name Prefix</label>
                            <input type="text" name="brand_name_prefix" id="brand_name_prefix" class="form-control" value="{{ $settings['brand_name_prefix'] ?? '' }}">
                        </div>

                        <div class="form-group">
                            <label for="brand_name">Brand Name</label>
                            <input type="text" name="brand_name" id="brand_name" class="form-control" value="{{ $settings['brand_name'] ?? '' }}">
                        </div>

                        <div class="form-group">
                            <label for="brand_tagline">Brand Tagline</label>
                            <input type="text" name="brand_tagline" id="brand_tagline" class="form-control" value="{{ $settings['brand_tagline'] ?? '' }}">
                        </div>

                        <div class="form-group">
                            <label for="contact_no">Contact No</label>
                            <input type="text" name="contact_no" id="contact_no" class="form-control" value="{{ $settings['contact_no'] ?? '' }}">
                        </div>

                        <div class="form-group">
                            <label for="whatsapp">WhatsApp</label>
                            <input type="text" name="whatsapp" id="whatsapp" class="form-control" value="{{ $settings['whatsapp'] ?? '' }}">
                        </div>

                        <div class="row">
                        @php 
                            $needs = json_decode($settings['developer_needs']);
                        @endphp
                        <div class="form-group col-md-3">
                            <label for="whatsapp">Developer Needs Sections</label>
                            <textarea type="text" name="developer_needs[]" id="developer_need_1" class="form-control" >{{$needs[0]}}</textarea>
                        </div>
                        
                        <div class="form-group col-md-3">
                            <label for="whatsapp"></label>
                            <textarea type="text" name="developer_needs[]" id="developer_need_2" class="form-control" >{{$needs[1]}}</textarea>
                        </div>
                        
                        <div class="form-group col-md-3">
                            <label for="whatsapp"></label>
                            <textarea type="text" name="developer_needs[]" id="developer_need_3" class="form-control" >{{$needs[2]}}</textarea>
                        </div>
                        
                        <div class="form-group col-md-3">
                            <label for="whatsapp"></label>
                            <textarea type="text" name="developer_needs[]" id="developer_need_4" class="form-control" >{{$needs[3]}}</textarea>
                        </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
