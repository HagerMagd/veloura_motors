@extends('layouts.layout-admin-dashboard.app')

@section('title', 'Add New Car')

@section('body')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">
                Add New Car
            </h2>

            <p class="text-muted">
                Fill in the vehicle information below.
            </p>

        </div>



        <a href="{{ route('dashboard.cars.index') }}" class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Back

        </a>

    </div>



    <form action="{{ route('dashboard.cars.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="row">

            <!-- LEFT -->

            <div class="col-lg-8">

                <div class="dashboard-box">

                    <h4 class="mb-4">

                        Car Information

                    </h4>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Car Name
                            </label>

                            <input type="text" class="form-control" name="name" value="{{ old('name') }}">

                            @error('name')
                                <small class="text-danger">

                                    {{ $message }}

                                </small>
                            @enderror

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Model
                            </label>

                            <input type="text" class="form-control" name="model" value="{{ old('model') }}">

                        </div>

                        @error('model')
                            <small class="text-danger">

                                {{ $message }}

                            </small>
                        @enderror

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Year
                            </label>

                            <input type="number" class="form-control" name="year" value="{{ old('year') }}">

                        </div>

                        @error('year')
                            <small class="text-danger">

                                {{ $message }}

                            </small>
                        @enderror

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Price
                            </label>

                            <input type="number" class="form-control" name="price" value="{{ old('price') }}">

                        </div>
                        @error('price')
                            <small class="text-danger">

                                {{ $message }}

                            </small>
                        @enderror

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                Mileage
                            </label>

                            <input type="number" class="form-control" name="mileage" value="{{ old('mileage') }}">

                        </div>
                        @error('mileage')
                            <small class="text-danger">

                                {{ $message }}

                            </small>
                        @enderror
                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Fuel Type

                            </label>

                            <select class="form-select" name="fuel_type">

                                <option value="">
                                    Choose...
                                </option>

                                <option value="petrol">Petrol</option>

                                <option value="diesel">Diesel</option>

                                <option value="electric">Electric</option>

                                <option value="hybrid">Hybrid</option>

                            </select>

                        </div>
                        @error('fuel_type')
                            <small class="text-danger">

                                {{ $message }}

                            </small>
                        @enderror

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Transmission

                            </label>

                            <select class="form-select" name="transmission">

                                <option value="">
                                    Choose...
                                </option>

                                <option value="automatic">

                                    Automatic

                                </option>

                                <option value="manual">

                                    Manual

                                </option>

                            </select>

                        </div>
                        @error('transmission')
                            <small class="text-danger">

                                {{ $message }}

                            </small>
                        @enderror

                        <div class="col-12">

                            <label class="form-label">

                                Description

                            </label>

                            <textarea rows="6" class="form-control" name="desc">{{ old('desc') }}</textarea>

                        </div>

                        @error('desc')
                            <small class="text-danger">

                                {{ $message }}

                            </small>
                        @enderror

                    </div>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="col-lg-4">

                <div class="dashboard-box">

                    <h4 class="mb-4">

                        Car Settings

                    </h4>

                    <div class="mb-3">

                        <label class="form-label">

                            Brand

                        </label>

                        <select class="form-select" name="brand_id">

                            <option selected disabled>

                                Select Brand

                            </option>

                            @foreach ($all_brands as $brand)
                                <option value="{{ $brand->id }}">

                                    {{ $brand->name }}

                                </option>
                            @endforeach

                        </select>

                    </div>
                    @error('brand_id')
                        <small class="text-danger">

                            {{ $message }}

                        </small>
                    @enderror

                    <div class="mb-3">

                        <label class="form-label">

                            Status

                        </label>

                        <select class="form-select" name="status">

                            <option selected disabled>

                                select

                            </option>
                            <option value="1">

                                Available

                            </option>

                            <option value="0">

                                Not Available

                            </option>

                        </select>

                    </div>

                    @error('status')
                        <small class="text-danger">

                            {{ $message }}

                        </small>
                    @enderror

                    <div class="mb-3">

                        <label class="form-label">

                            Featured

                        </label>

                        <select class="form-select" name="featured">
                            <option selected disabled>

                                select

                            </option>

                            <option value="1">

                                Yes

                            </option>

                            <option value="0">

                                No

                            </option>

                        </select>
                        @error('featured')
                            <small class="text-danger">

                                {{ $message }}

                            </small>
                        @enderror

                    </div>


                    <div class="mb-4">

                        <label class="form-label">

                            Car Images

                        </label>

                        <input id="car_images" type="file" name="images[]" class="form-control" multiple>

                    </div>
                    @error('images')
                        <small class="text-danger">

                            {{ $message }}

                        </small>
                    @enderror

                    <button class="btn btn-dashboard w-100">

                        <i class="bi bi-check-circle"></i>

                        Save Car

                    </button>

                </div>

            </div>

        </div>

    </form>

@endsection

@push('js')
    <script>
        $('#car_images').fileinput({
            theme: 'fa5',
            allowedFileTypes: ['image'],
            showUpload: false,
            maxFileCount: 5,
            overwriteInitial: false,
            browseClass: "btn btn-primary",
            removeClass: "btn btn-danger",

            showRemove: true,
            showCancel: true,
            showClose: true,

            initialPreviewAsData: true
        });
    </script>

  
@endpush
