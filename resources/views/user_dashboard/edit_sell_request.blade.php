@extends('layouts.user-dashboard.app')

@section('title', 'Edit Sell Request')

@section('body')

@if ($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="sell-edit-page">

    {{-- Header --}}
    <div class="sell-edit-header">

        <div>
            <a href="{{route('dashboard.user.sell')}}"
               class="sell-back-link">
                <i class="bi bi-arrow-left"></i>
                Back to Sell Request
            </a>

            <span class="sell-page-subtitle">
                EDIT SELL REQUEST
            </span>

            <h1>Edit Your Request</h1>

            <p>
                Update your vehicle information and request details.
            </p>
        </div>
        @if ($sell_car->status == 0)
              <div class="sell-edit-status pending">
            <span></span>
             PendingReview
        </div>
        @endif

      

    </div>


    {{-- Form --}}
    <form action="{{route('dashboard.user.sell.updata',$sell_car->id)}}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')


        <div class="sell-edit-layout">

            {{-- Main --}}
            <div class="sell-edit-main">

                <input type="hidden" name="deleted_images" id="deleted_images">
                {{-- Vehicle Photos --}}
                <div class="sell-edit-card">

                    <div class="sell-edit-card-header">

                        <div>
                            <h3>Vehicle Photos</h3>
                            <p>
                                Manage the photos submitted with your request.
                            </p>
                        </div>

                        <span class="photos-count">
                            {{ $sell_car->sellImages->count() }}
                        </span>

                    </div>


                    {{-- Existing Images --}}
                    <div class="edit-images-grid">

                        @forelse ($sell_car->sellImages as $image)

                            <div class="edit-image-item">

                                <img
                                    src="{{ asset('uploads/' . $image->image_path) }}"
                                    alt="{{ $sell_car->car_name }}"
                                >

                              <button
    type="button"
    class="remove-image-btn"
    data-image-id="{{ $image->id }}"
    title="Remove image">

    <i class="bi bi-x-lg"></i>

</button>

                            </div>

                        @empty

                            <div class="edit-no-images">
                                <i class="bi bi-images"></i>
                                <span>No images uploaded.</span>
                            </div>

                        @endforelse

                    </div>


                    {{-- Add New Images --}}
                    <div class="add-images-box">

                        <div class="add-images-icon">
                            <i class="bi bi-cloud-arrow-up"></i>
                        </div>

                        <div class="add-images-content">

                            <strong>Add More Photos</strong>

                            <span>
                                Upload additional photos of your vehicle.
                            </span>

                            <label for="images" class="choose-images-btn">
                                <i class="bi bi-plus-lg"></i>
                                Choose Photos
                            </label>

                            <input
                                type="file"
                                id="images"
                                name="image_path[]"
                                multiple
                                accept="image/*"
                                hidden
                            >

                        </div>

                    </div>

                </div>



                {{-- Vehicle Information --}}
                <div class="sell-edit-card">

                    <div class="sell-edit-card-header">

                        <div>
                            <h3>Vehicle Information</h3>

                            <p>
                                Update the details of your vehicle.
                            </p>
                        </div>

                    </div>


                    <div class="edit-form-grid">

                        {{-- Car Name --}}
                        <div class="edit-form-group">

                            <label for="car_name">
                                Car Name
                            </label>

                            <div class="edit-input-wrapper">
                                <i class="bi bi-car-front"></i>

                                <input
                                    type="text"
                                    id="car_name"
                                    name="car_name"
                                    value="{{ old('car_name', $sell_car->car_name) }}"
                                    placeholder="Enter car name"
                                >
                            </div>

                        </div>


                        {{-- Brand --}}
                     <div class="edit-form-group">

    <label for="car_brand">
        Brand
    </label>

    <div class="edit-select-wrapper">

        <i class="bi bi-car-front edit-select-icon"></i>

        <select
            id="car_brand"
            name="car_brand"
            class="edit-form-control">

            <option value="">
                Select car brand
            </option>

            <option value="Mercedes"
                {{ old('car_brand', $sell_car->car_brand) == 'Mercedes' ? 'selected' : '' }}>
                Mercedes
            </option>

            <option value="BMW"
                {{ old('car_brand', $sell_car->car_brand) == 'BMW' ? 'selected' : '' }}>
                BMW
            </option>

            <option value="Audi"
                {{ old('car_brand', $sell_car->car_brand) == 'Audi' ? 'selected' : '' }}>
                Audi
            </option>

            <option value="Porsche"
                {{ old('car_brand', $sell_car->car_brand) == 'Porsche' ? 'selected' : '' }}>
                Porsche
            </option>

            <option value="Ferrari"
                {{ old('car_brand', $sell_car->car_brand) == 'Ferrari' ? 'selected' : '' }}>
                Ferrari
            </option>

            <option value="Bentley"
                {{ old('car_brand', $sell_car->car_brand) == 'Bentley' ? 'selected' : '' }}>
                Bentley
            </option>

        </select>

    </div>

</div>

                        {{-- Year --}}
                        <div class="edit-form-group">

                            <label for="year">
                                Model Year
                            </label>

                            <div class="edit-input-wrapper">
                                <i class="bi bi-calendar3"></i>

                                <input
                                    type="number"
                                    id="year"
                                    name="year"
                                    value="{{ old('year', $sell_car->year) }}"
                                    placeholder="2025"
                                >
                            </div>

                        </div>


                        {{-- Mileage --}}
                        <div class="edit-form-group">

                            <label for="maileage">
                                Mileage
                            </label>

                            <div class="edit-input-wrapper">
                                <i class="bi bi-speedometer2"></i>

                                <input
                                    type="number"
                                    id="maileage"
                                    name="maileage"
                                    value="{{ old('maileage', $sell_car->maileage) }}"
                                    placeholder="Enter mileage"
                                >
                            </div>

                        </div>


                        {{-- Transmission --}}
                        <div class="edit-form-group">

                            <label for="transmission">
                                Transmission
                            </label>

                            <div class="edit-input-wrapper">
                                <i class="bi bi-gear"></i>

                                <select
                                    id="transmission"
                                    name="transmission">

                                    <option value="">
                                        Select transmission
                                    </option>

                                    <option value="automatic"
                                        {{ old('transmission', $sell_car->transmission) == 'automatic' ? 'selected' : '' }}>
                                        Automatic
                                    </option>

                                    <option value="manual"
                                        {{ old('transmission', $sell_car->transmission) == 'manual' ? 'selected' : '' }}>
                                        Manual
                                    </option>

                                </select>

                            </div>

                        </div>


                        {{-- Fuel Type --}}
                        <div class="edit-form-group">

                            <label for="fuel_type">
                                Fuel Type
                            </label>

                            <div class="edit-input-wrapper">
                                <i class="bi bi-fuel-pump"></i>

                                <select
                                    id="fuel_type"
                                    name="fuel_type">

                                    <option value="">
                                        Select fuel type
                                    </option>

                                    <option value="petrol"
                                        {{ old('fuel_type', $sell_car->fuel_type) == 'petrol' ? 'selected' : '' }}>
                                        Petrol
                                    </option>

                                    <option value="diesel"
                                        {{ old('fuel_type', $sell_car->fuel_type) == 'diesel' ? 'selected' : '' }}>
                                        Diesel
                                    </option>

                                    <option value="electric"
                                        {{ old('fuel_type', $sell_car->fuel_type) == 'electric' ? 'selected' : '' }}>
                                        Electric
                                    </option>

                                    <option value="hybrid"
                                        {{ old('fuel_type', $sell_car->fuel_type) == 'hybrid' ? 'selected' : '' }}>
                                        Hybrid
                                    </option>

                                </select>

                            </div>

                        </div>


                        {{-- Expected Price --}}
                        <div class="edit-form-group">

                            <label for="price">
                                Expected Price
                            </label>

                            <div class="edit-input-wrapper">
                                <i class="bi bi-currency-dollar"></i>

                                <input
                                    type="number"
                                    id="price"
                                    name="price"
                                    value="{{ old('price', $sell_car->price) }}"
                                    placeholder="Enter expected price"
                                >
                            </div>

                        </div>

                    </div>

                </div>


                
                {{-- Message --}}
                <div class="sell-edit-card">

                      @if ($sell_car->message)
                      <div class="sell-edit-card-header">

                        <div>
                            <h3>Your Message</h3>

                            <p>
                                {{$sell_car->message}}
                            </p>
                        </div>

                    </div>
                @else

                <h3>No Message Provided </h3>
                    
                @endif

                  


                    <div class="edit-form-group">

                        <label for="message">
                            Additional Information
                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            placeholder="Tell us anything important about your vehicle..."
                        >{{ old('message', $sell_car->message) }}</textarea>

                    </div>

                </div>


                {{-- Actions --}}
                <div class="edit-form-actions">

                    <a
                        href="{{route('dashboard.user.sell')}}"
                        class="edit-cancel-btn">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="edit-save-btn">

                        <i class="bi bi-check-lg"></i>
                        Save Changes

                    </button>

                </div>


            </div>



            {{-- Sidebar --}}
            <div class="sell-edit-sidebar">

                <div class="sell-edit-card">

                    <div class="sell-edit-card-header">

                        <div>
                            <h3>Request Information</h3>
                        </div>

                    </div>


                    <div class="edit-request-info">

                        <div>
                            <span>Request ID</span>
                            <strong>#{{ $sell_car->id }}</strong>
                        </div>

                        <div>
                            <span>Submitted</span>
                            <strong>
                                {{ $sell_car->created_at->format('d M, Y') }}
                            </strong>
                        </div>

                        <div>
                            <span>Status</span>

                            <strong class="pending-info">
                                Pending Review
                            </strong>
                        </div>

                    </div>

                </div>


                {{-- Notice --}}
                <div class="edit-notice">

                    <div class="edit-notice-icon">
                        <i class="bi bi-info-circle"></i>
                    </div>

                    <div>
                        <h4>Important</h4>

                        <p>
                            Your request is currently under review.
                            Changes will be saved and reviewed again by our team.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection
@push('js')
    <script>

document.addEventListener('DOMContentLoaded', function () {

    const deletedImagesInput = document.getElementById('deleted_images');

    let deletedImages = [];

    document.querySelectorAll('.remove-image-btn').forEach(function (button) {

        button.addEventListener('click', function () {

            const imageId = this.dataset.imageId;

            // Add image ID to deleted list
            if (!deletedImages.includes(imageId)) {
                deletedImages.push(imageId);
            }

            // Update hidden input
            deletedImagesInput.value = deletedImages.join(',');

            // Remove image from page
            this.closest('.edit-image-item').remove();

        });

    });

});

</script>
@endpush