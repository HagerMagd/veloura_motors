@extends('layouts.layout-admin-dashboard.app')

@section('body')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>
    </div>
@endif


<div class="container-fluid booking-requests-page">


    {{-- =====================================================
        PAGE HEADER
    ====================================================== --}}

    <div class="car-page-header">

        <div>
            <h2>
                Car Details
            </h2>

            <p>
                Review vehicle information and booking status
            </p>
        </div>

        <a href="{{route('dashboard.booking-requests.index')}}" class="btn btn-outline-dashboard">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Requests
        </a>

    </div>


    {{-- =====================================================
        CAR OVERVIEW
    ====================================================== --}}

    <div class="row g-4">

        {{-- =================================================
            LEFT : CAR IMAGE
        ================================================== --}}

        <div class="col-lg-7">

            <div class="dashboard-box car-gallery-card">

                <div class="car-main-image">
                    @if ($car->carimages->count() > 0)

                    <img
                        src="{{'uploads/'.$car->carimages->first()->path}}"
                        alt="{{$car->name}}">



                    @endif


                </div>


                {{-- Thumbnails --}}

                <div class="car-thumbnails">

                    @if ($car->carimages->count() > 1)
                    @foreach ( $car->carimages as $image )
                    <div class="car-thumbnail active">

                        <img
                            src="{{'uploads/'.$image->path}}"
                            alt="BMW X5">

                    </div>
                    @endforeach


                    @else
                    <img
                        src="{{ asset('images/no-image.png') }}"
                        alt="No image">

                    @endif





                </div>

            </div>

        </div>


        {{-- =================================================
            RIGHT : CAR BASIC INFORMATION
        ================================================== --}}

        <div class="col-lg-5">

            <div class="dashboard-box car-summary-card">

                {{-- Brand --}}

                <span class="car-brand">
                    {{$car->brand->name}}
                </span>


                {{-- Name --}}

                <h1 class="car-name">
                    {{$car->name}}
                </h1>


                <p class="car-model">
                    {{$car->model}}
                </p>


                {{-- Price --}}

                <div class="car-price-box">

                    <small>
                        Price
                    </small>

                    <strong>
                        {{$car->price}}
                    </strong>

                </div>


                {{-- Status --}}

                <div class="car-status-box">

                    <div>

                        <small>
                            Vehicle Status
                        </small>
                        @if ($car->status == 1)

                        <div class="vehicle-status available">
                            <span class="status-dot"></span>
                            Available
                        </div>

                        @else

                        <div class="vehicle-status unavailable">
                            <span class="status-dot"></span>
                            Not Available
                        </div>

                        @endif


                    </div>


                    <div>

                        <small>
                            Booking Status
                        </small>

                        @if ($car->booking_requests->contains('status','approved'))
                            
                        <div class="vehicle-status reserved">

                            <span class="status-dot"></span>

                            Reserved

                        </div>
                        @elseif ($car->booking_requests->contains('status','pending'))
                        <div class="vehicle-status pending">

                            <span class="status-dot"></span>

                            pending

                        </div>
                        @else
                        
                        <div class="vehicle-status available">

                            <span class="status-dot"></span>

                            Not Reserved

                        </div>
                            
                        @endif


                    </div>

                </div>


                <hr>


                {{-- Quick Info --}}

                <div class="car-quick-info">

                    <div>

                        <i class="bi bi-calendar3"></i>

                        <span>
                            Year
                        </span>

                        <strong>
                            {{$car->year}}
                        </strong>

                    </div>


                    <div>

                        <i class="bi bi-speedometer2"></i>

                        <span>
                            Mileage
                        </span>

                        <strong>
                            {{$car->mileage}}
                        </strong>

                    </div>


                    <div>

                        <i class="bi bi-fuel-pump"></i>

                        <span>
                            Fuel
                        </span>

                        <strong>
                            {{$car->fuel_type}}
                        </strong>

                    </div>


                    <div>

                        <i class="bi bi-gear"></i>

                        <span>
                            Transmission
                        </span>

                        <strong>
                            {{$car->transmission}}
                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =====================================================
        VEHICLE DETAILS
    ====================================================== --}}

    <div class="dashboard-box vehicle-details-box">

        <div class="section-title">

            <div>

                <h4>
                    <i class="bi bi-car-front me-2"></i>
                    Vehicle Details
                </h4>

                <p>
                    Complete information about this vehicle
                </p>

            </div>

        </div>


        <div class="vehicle-details-grid">


            <div class="vehicle-detail-item">

                <span>
                    Brand
                </span>

                <strong>
                    {{$car->brand->name}}
                </strong>

            </div>


            <div class="vehicle-detail-item">

                <span>
                    Model
                </span>

                <strong>
                {{$car->model}}
                </strong>

            </div>


            <div class="vehicle-detail-item">

                <span>
                    Year
                </span>

                <strong>
                     {{$car->year}}
                </strong>

            </div>


            <div class="vehicle-detail-item">

                <span>
                    Mileage
                </span>

                <strong>
                     {{$car->mileage}}
                </strong>

            </div>


            <div class="vehicle-detail-item">

                <span>
                    Fuel Type
                </span>

                <strong>
                     {{$car->fuel_type}}
                </strong>

            </div>


            <div class="vehicle-detail-item">

                <span>
                    Transmission
                </span>

                <strong>
                    Automatic
                </strong>

            </div>


            <div class="vehicle-detail-item">

                <span>
                    Price
                </span>

                <strong class="gold-text">
                     {{$car->price}}
                </strong>

            </div>


            <div class="vehicle-detail-item">

                <span>
                    Vehicle ID
                </span>

                <strong>
                    #{{$car->id}}
                </strong>

            </div>

        </div>

    </div>



    {{-- =====================================================
        DESCRIPTION
    ====================================================== --}}

    <div class="dashboard-box">

        <div class="section-title">

            <div>

                <h4>
                    <i class="bi bi-card-text me-2"></i>
                    Description
                </h4>

                <p>
                    Vehicle description
                </p>

            </div>

        </div>


        <div class="car-description">

            <p>
               {{$car->desc}}
            </p>

        </div>

    </div>



    {{-- =====================================================
        CURRENT BOOKING
    ====================================================== --}}

    <div class="dashboard-box booking-status-card">

        <div class="section-title">

            <div>

                <h4>
                    <i class="bi bi-calendar-check me-2"></i>
                    Current Booking
                </h4>

                <p>
                    Information about the current booking request
                </p>

            </div>


            <span class="booking-request-status pending">
                {{$book_request->status}}
            </span>

        </div>


        <div class="booking-customer-box">

            {{-- Customer --}}

            <div class="booking-customer">

                <div class="booking-customer-avatar">
                    {{ strtoupper(substr($book_request->user->name, 0, 1)) }}
                </div>

                <div>

                    <strong>
                       {{$book_request->user->name}}
                    </strong>

                    <small>
                       {{ $book_request->user->email}}
                    </small>

                </div>

            </div>


            {{-- Request Date --}}

            <div class="booking-info">

                <span>
                    Request Date
                </span>

                <strong>
                    {{ $book_request->created_at->format('d M Y') }}
                </strong>

            </div>


            {{-- Request Time --}}

            <div class="booking-info">

                <span>
                    Time
                </span>

                <strong>
                    {{ $book_request->created_at->format('h:i A') }}
                </strong>

            </div>

        </div>


        {{-- Message --}}

        <div class="booking-message-box">

            <span>
                Customer Message
            </span>

            <p>
               {{$book_request->desc}}
            </p>

        </div>

    </div>



    {{-- =====================================================
        ACTIONS
    ====================================================== --}}

    <div class="dashboard-box booking-actions-card">

        <div>

            <h5>
                Booking Decision
            </h5>

            <p>
                Review the vehicle and booking information before
                making your decision.
            </p>

        </div>


        <div class="booking-actions">
                    <form action="{{ route('dashboard.booking.approve.car', $book_request->id) }}" method="POST">
            @csrf
           

            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle me-1"></i>
                Approve Request
            </button>
        </form>
        

<form action="{{ route('dashboard.booking.Reject.car', $book_request->id) }}" method="POST">
    @csrf

    <button type="submit" class="btn btn-outline-danger">
        <i class="bi bi-x-circle me-1"></i>
        Reject Request
    </button>
</form>

        </div>

    </div>

</div>

@endsection