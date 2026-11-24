@extends('layouts.layouts_frontend.app')
@section('title')
    Booking Request 
@endsection
@section('body')
    <section class="booking-section py-5">
    <div class="container">

        <div class="row g-5">

            <!-- Car Summary -->
            <div class="col-lg-5">

                <div class="car-summary-card">

                    <img src="{{$car->carimages->first() ? asset($car->carimages->first()->path) :
                    "No Images" }}"
                        class="img-fluid rounded-4 mb-4 main-booking-img"
                        alt="Car Image">

                    <h2 class="car-title">
                        {{ $car->name }}
                    </h2>

                    <div class="car-info mt-4">

                        <div class="info-item">
                            <span>Brand:</span>
                            <strong>{{ $car->brand->name }}</strong>
                        </div>

                        <div class="info-item">
                            <span>Model:</span>
                            <strong>{{ $car->model }}</strong>
                        </div>

                        <div class="info-item">
                            <span>Year:</span>
                            <strong>{{ $car->year }}</strong>
                        </div>

                        <div class="info-item">
                            <span>Price:</span>
                            <strong>${{ $car->price }}</strong>
                        </div>

                    </div>

                </div>

            </div>

            <!-- Booking Form -->
            
<!-- Booking Form -->
<div class="col-lg-7">

    @auth
        <div class="booking-form-card">

            <h2 class="mb-4">
                Request This Car
            </h2>
            @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

            <form action="{{ route('booking.request', $car->id) }}" method="POST">
                @csrf

                <div class="row g-4">
                
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control custom-input"
                            placeholder="Enter your name"
                            value="{{ old('name', auth()->user()->name) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>

                        <input
                            type="tel"
                            name="phone"
                            class="form-control custom-input"
                            placeholder="Enter your phone"
                            value="{{ old('phone',auth()->user()->phone) }}"
                            required
                        >
                    </div>

                    <div class="col-12">
                        <label class="form-label">Email Address</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control custom-input"
                            placeholder="Enter your email"
                            value="{{ old('email', auth()->user()->email) }}"
                            required
                        >
                    </div>

                    <div class="col-12">
                        <label class="form-label">Message</label>

                        <textarea
                            name="messege"
                            rows="5"
                            class="form-control custom-input"
                            placeholder="I want to book this car..."
                        >{{ old('message') }}</textarea>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn booking-btn w-100">
                            <i class="bi bi-send me-2"></i>
                            Send Request
                        </button>
                    </div>

                </div>
            </form>

        </div>

    @else

        <div class="booking-login-card text-center">

            <div class="booking-login-icon">
                <i class="bi bi-person-lock"></i>
            </div>

            <h3>Ready to Book Your Dream Car?</h3>

            <p>
                Please log in to your account to submit a booking request
                and take the next step toward your dream car.
            </p>

            <a href="{{ route('login') }}" class="btn booking-login-btn">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Log In to Continue
            </a>

            <div class="booking-register-link">
                Don't have an account?
                <a href="{{ route('register') }}">Create one</a>
            </div>

        </div>

    @endauth

</div>


        </div>

    </div>
</section>
@endsection