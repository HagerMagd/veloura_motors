@extends('layouts.user-dashboard.app')

@section('body')

<div class="user-dashboard-page">

    <div class="container">

        {{-- PAGE HEADER --}}
        <div class="dashboard-header">
            <div>
                <span class="dashboard-subtitle">MY ACCOUNT</span>
                <h1>My Bookings</h1>
                <p>View and manage all your car booking requests.</p>
            </div>

            <a href="{{route('cars.index') }}" class="browse-cars-btn">
                <i class="bi bi-car-front"></i>
                Browse Cars
            </a>
        </div>


        {{-- BOOKINGS --}}
        <div class="bookings-section">

            @forelse(auth()->user()->bookingRequests as $booking)

                <div class="booking-card">

                    {{-- CAR IMAGE --}}
                    <div class="booking-image">

                       @if($booking->car && $booking->car->carimages->isNotEmpty())

    <img
        src="{{ asset('uploads/' . $booking->car->carimages->first()->path) }}"
        alt="{{ $booking->car->name }}"
    >

@else

    <div class="no-car-image">
        <i class="bi bi-car-front"></i>
    </div>

@endif

                    </div>


                    {{-- BOOKING INFO --}}
                    <div class="booking-content">

                        <div class="booking-top">

                            <div>
                                <span class="booking-label">BOOKING #{{ $booking->id }}</span>

                                <h3>
                                    {{ $booking->car->name ?? 'Car Not Available' }}
                                </h3>
                            </div>


                            {{-- STATUS --}}
                            @if($booking->status === 'pending')

                                <span class="booking-status status-pending">
                                    <i class="bi bi-clock"></i>
                                    Pending
                                </span>

                            @elseif($booking->status === 'approved')

                                <span class="booking-status status-approved">
                                    <i class="bi bi-check-circle"></i>
                                    Approved
                                </span>

                            @elseif($booking->status === 'rejected')

                                <span class="booking-status status-rejected">
                                    <i class="bi bi-x-circle"></i>
                                    Rejected
                                </span>

                            @endif

                        </div>


                        {{-- DETAILS --}}
                        <div class="booking-details">

                            <div class="booking-detail">
                                <i class="bi bi-calendar3"></i>

                                <div>
                                    <span>Date</span>
                                    <strong>
                                        {{ $booking->created_at->format('d M Y') }}
                                    </strong>
                                </div>
                            </div>


                            <div class="booking-detail">
                                <i class="bi bi-clock"></i>

                                <div>
                                    <span>Time</span>
                                    <strong>
                                        {{ $booking->created_at->format('h:i A') }}
                                    </strong>
                                </div>
                            </div>


                            @if($booking->car)

                                <div class="booking-detail">
                                    <i class="bi bi-cash-stack"></i>

                                    <div>
                                        <span>Price</span>
                                        <strong>
                                            ${{ number_format($booking->car->price) }}
                                        </strong>
                                    </div>
                                </div>

                            @endif

                        </div>


                        {{-- MESSAGE --}}
                        @if($booking->messege)

                            <div class="booking-message">
                                <i class="bi bi-chat-left-text"></i>

                                <span>
                                    {{ $booking->messege }}
                                </span>
                            </div>

                        @endif


                      {{-- ACTION --}}
<div class="booking-actions">

    @if($booking->car)

        <button
            type="button"
            class="view-car-btn"
            data-bs-toggle="modal"
            data-bs-target="#carModal{{ $booking->id }}"
        >
            View Car
            <i class="bi bi-arrow-right"></i>
        </button>

    @endif

</div>

                    </div>

                </div>

                @if($booking->car)

    @php
        $car = $booking->car;
        $carImage = $car->carimages->first();
    @endphp

    <div
        class="modal fade"
        id="carModal{{ $booking->id }}"
        tabindex="-1"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content">

                {{-- HEADER --}}
                <div class="modal-header">
                    <h5 class="modal-title">
                        {{ $car->name }}
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>
                </div>

                {{-- BODY --}}
                <div class="modal-body">

                    @if($carImage)

                        <img
                            src="{{ asset('uploads/' . $carImage->path) }}"
                            alt="{{ $car->name }}"
                            class="img-fluid rounded w-100 mb-4"
                            style="max-height: 350px; object-fit: cover;"
                        >

                    @endif

                    <h4>{{ $car->name }}</h4>

                    <h5 class="text-primary">
                        {{ number_format($car->price) }}
                    </h5>

                    <hr>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <strong>Brand:</strong>
                            {{ $car->brand->name ?? 'N/A' }}
                        </div>

                        <div class="col-md-6">
                            <strong>Model:</strong>
                            {{ $car->model ?? 'N/A' }}
                        </div>

                        <div class="col-md-6">
                            <strong>Year:</strong>
                            {{ $car->year ?? 'N/A' }}
                        </div>

                        <div class="col-md-6">
                            <strong>Fuel Type:</strong>
                            {{ $car->fuel_type ?? 'N/A' }}
                        </div>

                        <div class="col-md-6">
                            <strong>Transmission:</strong>
                            {{ $car->transmission ?? 'N/A' }}
                        </div>

                        <div class="col-md-6">
                            <strong>Mileage:</strong>
                            {{ $car->mileage ?? 'N/A' }}
                        </div>

                    </div>

                    @if($car->description)

                        <hr>

                        <h6>Description</h6>

                        <p>{{ $car->description }}</p>

                    @endif

                </div>

                {{-- FOOTER --}}
                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Close
                    </button>

                </div>

            </div>

        </div>
    </div>

@endif

            @empty

                {{-- EMPTY STATE --}}
                <div class="empty-bookings">

                    <div class="empty-icon">
                        <i class="bi bi-calendar-x"></i>
                    </div>

                    <h3>No Bookings Yet</h3>

                    <p>
                        You haven't made any booking requests yet.
                        Start exploring our cars and find your perfect one.
                    </p>

                    <a href="{{ route('cars.index') }}" class="browse-cars-btn">
                        <i class="bi bi-car-front"></i>
                        Explore Cars
                    </a>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection