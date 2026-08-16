@extends('layouts.layout-admin-dashboard.app')

@section('title')
Edit Car 
@endsection

@section('body')

<div class="container-fluid">

    <div class="page-header mb-4 d-flex justify-content-between align-items-center">

        <div>

            <h2>Edit {{ $car->name }} Car</h2>

            <p class="text-muted">
                Update vehicle information
            </p>

        </div>

        <a href="{{ route('dashboard.cars.index') }}" class="btn btn-outline-dark">

            <i class="bi bi-arrow-left"></i>

            Back

        </a>

    </div>
     <div class="dashboard-box mb-4">

                    <div class="dashboard-box mb-4">

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <h4 class="mb-0">
                                Current Car Images
                            </h4>

                            <span class="badge bg-dark">
                                {{ $car->carimages->count() }} Images
                            </span>

                        </div>

                        @if($car->carimages->isNotEmpty())

                        <div class="row g-3">

                            @foreach($car->carimages as $image)

                            <div class="col-lg-4 col-md-6">

                                <div class="gallery-card">

                                    <img
                                        src="{{ asset(('uploads/').$image->path) }}"
                                        alt="Car Image">

                                    <div class="gallery-overlay">

                                        <button
                                            type="button"
                                            class="btn btn-light btn-sm preview-btn"
                                            data-image="{{ asset(('uploads/').$image->path) }}">

                                            <i class="bi bi-eye-fill"></i>

                                        </button>

                                        <form action="{{ route('dashboard.car.images.destroy',$image->id) }}"
                                            method="POST"
                                            class="delete-image-form">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete-image">

                                                <i class="bi bi-trash-fill"></i>

                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>

                            @endforeach

                        </div>

                        @else

                        <div class="text-center py-5">

                            <i class="bi bi-image fs-1 text-muted"></i>

                            <p class="mt-3 text-muted">
                                No Images Found
                            </p>

                        </div>

                        @endif

                    </div>



    <form action="{{ route('dashboard.cars.update',$car->id) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-lg-8">

                <div class="dashboard-box">

                    <h4 class="mb-4">
                        Basic Information
                    </h4>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label>Name</label>

                            <input type="text"
                                class="form-control"
                                name="name"
                                value="{{ old('name',$car->name) }}">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Model</label>

                            <input type="text"
                                class="form-control"
                                name="model"
                                value="{{ old('model',$car->model) }}">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label>Year</label>

                            <input type="number"
                                class="form-control"
                                name="year"
                                value="{{ old('year',$car->year) }}">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label>Price</label>

                            <input type="number"
                                class="form-control"
                                name="price"
                                value="{{ old('price',$car->price) }}">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label>Mileage</label>

                            <input type="number"
                                class="form-control"
                                name="mileage"
                                value="{{ old('mileage',$car->mileage) }}">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Fuel Type</label>

                            <select class="form-select" name="fuel_type">

                                <option value="petrol" @selected($car->fuel_type=='petrol')>Petrol</option>

                                <option value="diesel" @selected($car->fuel_type=='diesel')>Diesel</option>

                                <option value="electric" @selected($car->fuel_type=='electric')>Electric</option>

                                <option value="hybrid" @selected($car->fuel_type=='hybrid')>Hybrid</option>

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Transmission</label>

                            <select class="form-select" name="transmission">

                                <option value="automatic" @selected($car->transmission=='automatic')>Automatic</option>

                                <option value="manual" @selected($car->transmission=='manual')>Manual</option>

                            </select>

                        </div>
                        <div class="col-md-6 mb-3">

    <label class="form-label">
        Brand
    </label>

    <select class="form-select" name="brand_id">

        <option value="">
            Select Brand
        </option>

        @foreach($all_brands as $brand)

            <option
                value="{{ $brand->id }}"
                @selected(old('brand_id', $car->brand_id) == $brand->id)>
                {{ $brand->name }}

            </option>

        @endforeach

    </select>

</div>

                        <div class="col-md-12">

                            <label>Description</label>

                            <textarea
                                class="form-control"
                                rows="6"
                                name="desc">{{ old('desc',$car->desc) }}</textarea>

                        </div>

                    </div>

                </div>

            </div>


            <div class="col-lg-4">

    
                    <div class="dashboard-box mb-4">

                        <h4 class="mb-3">
                            Upload New Images
                        </h4>

                        <input
                            type="file"
                            name="images[]"
                            multiple
                            id="images"
                            class="form-control">

                    </div>


                    <div class="dashboard-box">

                        <h4 class="mb-3">
                            Settings
                        </h4>

                        <div class="form-check form-switch mb-3">
                            <input type="hidden" name="status" value="0">
                            <input
                                class="form-check-input"
                                type="checkbox"
                        
                                name="status" 
                                value="1" 
                                @checked($car->status) 
                                
                                > 

                            <label>
                                Available
                            </label>

                        </div>

                        <div class="form-check form-switch">
                            <input type="hidden" name="featured" value="0">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="featured"
                                value="1"
                                @checked($car->featured)>

                            <label>

                                Featured Car

                            </label>

                        </div>

                        <hr>

                        <button class="btn btn-dashboard w-100" type="submit">

                            <i class="bi bi-check-circle"></i>

                            Update Car

                        </button>

                    </div>
                    

                </div>

            </div>

  
</form>
</div>


<div class="modal fade" id="previewModal">

    <div class="modal-dialog modal-xl modal-dialog-centered">

        <div class="modal-content border-0">

            <div class="modal-body p-0">

                <img
                    id="previewImage"
                    class="w-100 rounded">

            </div>

        </div>

    </div>

</div>

@endsection

@push('js')
<script>
    const input = document.getElementById("images");

    const preview = document.getElementById("preview");

    input.addEventListener("change", function() {

        if (this.files.length) {

            preview.src = URL.createObjectURL(this.files[0]);

        }

    });
</script>

<script>
    document.querySelectorAll('.preview-btn').forEach(button => {

        button.addEventListener('click', function() {

            document.getElementById('previewImage').src = this.dataset.image;

            new bootstrap.Modal(document.getElementById('previewModal')).show();

        });

    });
</script>

<script>

document.querySelectorAll('.delete-image-form').forEach(form=>{

    form.addEventListener('submit',function(e){

        e.preventDefault();

        Swal.fire({

            title:'Delete Image?',

            text:"This image will be permanently deleted.",

            icon:'warning',

            showCancelButton:true,

            confirmButtonColor:'#d33',

            cancelButtonColor:'#6c757d',

            confirmButtonText:'Yes, Delete',

            cancelButtonText:'Cancel'

        }).then((result)=>{

            if(result.isConfirmed){

                form.submit();

            }

        });

    });

});

</script>

@endpush