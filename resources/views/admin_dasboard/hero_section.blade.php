@extends('layouts.layout-admin-dashboard.app')

@section('body')

<div class="container-fluid hero-form">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="mb-1">
                Add Hero Section
            </h2>

            <p class="text-muted mb-0">
                Create the main hero section for your website
            </p>

        </div>

        <a href="{{route('dashboard.home')}}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left me-2"></i>

            Back

        </a>

    </div>
    


    <form action="{{route('dashboard.hero-section.update',$hero_section->id)}}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row g-4">


            {{-- ========================= --}}
            {{-- Hero Information --}}
            {{-- ========================= --}}

            <div class="col-lg-8">

                <div class="dashboard-box">

                    <h4 class="mb-4">

                        <i class="bi bi-layout-text-window me-2"></i>

                        Hero Information

                    </h4>


                    {{-- Title --}}
                    <div class="mb-4">

                        <label class="form-label">
                            Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            placeholder="Enter hero title" value="{{$hero_section->title}}">

                    </div>


                    {{-- Subtitle --}}
                    <div class="mb-4">

                        <label class="form-label">
                            Subtitle
                        </label>

                        <textarea
                            name="subtitle"
                            class="form-control"
                            rows="4"
                            placeholder="Enter hero subtitle">{{$hero_section->subtitle}}</textarea>

                    </div>


                    {{-- Buttons --}}
                    <h5 class="mb-3">
                        Buttons
                    </h5>


                    <div class="row">

                        {{-- Button 1 --}}
                        <div class="col-md-6 mb-4">

                            <label class="form-label">
                                Button 1 Text
                            </label>

                            <input
                                type="text"
                                name="btn1_text"
                                class="form-control"
                                placeholder="Example: Explore Cars"
                                
                                value="{{$hero_section->btn1_text}}">

                        </div>


                        <div class="col-md-6 mb-4">

                            <label class="form-label">
                                Button 1 Link
                            </label>

                            <input
                                type="text"
                                name="btn1_link"
                                class="form-control"
                                placeholder="Example: /cars" value="{{$hero_section->btn1_link}}">

                        </div>


                        {{-- Button 2 --}}
                        <div class="col-md-6 mb-4">

                            <label class="form-label">
                                Button 2 Text
                            </label>

                            <input
                                type="text"
                                name="btn2_text"
                                class="form-control"
                                placeholder="Example: Contact Us"
                                value="{{$hero_section->btn2_text}}">

                        </div>


                        <div class="col-md-6 mb-4">

                            <label class="form-label">
                                Button 2 Link
                            </label>

                            <input
                                type="text"
                                name="btn2_link"
                                class="form-control"
                                placeholder="Example: /contact-us"
                                value="{{$hero_section->btn2_link}}">

                        </div>


                        {{-- Button 3 --}}
                        <div class="col-md-6 mb-4">

                            <label class="form-label">
                                Button 3 Text
                            </label>

                            <input
                                type="text"
                                name="btn3_text"
                                class="form-control"
                                placeholder="Example: Sell Your Car" value="{{$hero_section->btn3_text}}">

                        </div>


                        <div class="col-md-6 mb-4">

                            <label class="form-label">
                                Button 3 Link
                            </label>

                            <input
                                type="text"
                                name="btn3_link"
                                class="form-control"
                                placeholder="Example: /sellrequestcar"value="{{$hero_section->btn3_link}}">

                        </div>

                    </div>

                </div>

            </div>


            {{-- ========================= --}}
            {{-- Hero Image --}}
            {{-- ========================= --}}

            

        {{-- Hero Image --}}
<div class="col-lg-4">

    <div class="dashboard-box hero-image-box">

        <h4 class="mb-4">
            <i class="bi bi-image me-2"></i>
            Hero Image
        </h4>

        {{-- Current Image --}}
        <div class="mb-3">

            <label class="form-label">
                Current Image
            </label>

            <div class="hero-image-preview">

                <img
                    id="heroPreview"
                    src="{{ asset('uploads/'.$hero_section->image) }}"
                    alt="Hero Image"
                >

            </div>

        </div>

        {{-- Change Image --}}
        <div class="mb-3">

            <label class="form-label">
                Change Image
            </label>

            <input
                type="file"
                name="image"
                id="heroImage"
                class="form-control"
                accept="image/*"
            >

            <small class="text-muted d-block mt-2">
                Leave empty to keep the current image.
            </small>

        </div>

        <button
            type="submit"
            class="btn btn-dashboard w-100 mt-3">

            <i class="bi bi-check-circle me-2"></i>

            Update Hero Section

        </button>

    </div>

</div>


    </form>

</div>

@endsection


@push('js')

<script>

    const heroImage = document.getElementById('heroImage');
    const heroPreview = document.getElementById('heroPreview');

    heroImage.addEventListener('change', function(event) {

        const file = event.target.files[0];

        if (file) {

            const reader = new FileReader();

            reader.onload = function(e) {

                heroPreview.src = e.target.result;

            };

            reader.readAsDataURL(file);

        }

    });

</script>

@endpush