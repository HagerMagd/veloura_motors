@extends('layouts.layout-admin-dashboard.app')

@section('title','Create Testimonial')

@section('body')

<form action="{{ route('dashboard.testimonial.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

<div class="row">

    <div class="col-lg-8">

        <div class="dashboard-box">

            <h4 class="mb-4">

                Testimonial Information

            </h4>

            <div class="mb-3">

                <label>Name</label>

                <input type="text"
                       class="form-control"
                       name="name">

            </div>

            <div class="mb-3">

                <label>Job Title</label>

                <input type="text"
                       class="form-control"
                       name="job_title">

            </div>

            <div class="mb-3">

                <label>Comment</label>

                <textarea
                    class="form-control"
                    rows="6"
                    name="comment"></textarea>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="dashboard-box">

            <h4 class="mb-4">

                Photo

            </h4>

            <div class="logo-preview">

                <img id="previewImage"
                     src="{{ asset('assets/images/avatar.png') }}"
                     class="rounded-circle"
                     width="150"
                     height="150"
                     style="object-fit:cover;">

            </div>

            <input type="file"
                   class="form-control mt-3"
                   name="image"
                   id="imageInput">

            <hr>

            <label class="mb-2">

                Rating

            </label>

            <select
                class="form-select"
                name="rating">

                <option value="5">⭐⭐⭐⭐⭐</option>

                <option value="4">⭐⭐⭐⭐</option>

                <option value="3">⭐⭐⭐</option>

                <option value="2">⭐⭐</option>

                <option value="1">⭐</option>

            </select>

            <button
                class="btn btn-dashboard w-100 mt-4"  type="submit">

                Save Testimonial

            </button>

        </div>

    </div>

</div>

</form>

@endsection

@push('js')

<script>

document.getElementById('imageInput').addEventListener('change',function(e){

    let reader=new FileReader();

    reader.onload=function(){

        document.getElementById('previewImage').src=reader.result;

    }

    reader.readAsDataURL(e.target.files[0]);

});

</script>

@endpush