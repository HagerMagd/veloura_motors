@extends('layouts.layout-admin-dashboard.app')
@section('title')
    Home - AdminDashboard
@endsection

@section('body')
    <div class="dashboard-header">

        <h2 class="fw-bold">
            Welcome Back 👋
        </h2>

        <p class="text-muted">
            Here’s what's happening in your showroom today.
        </p>

    </div>
    <div class="container-fluid">

        <div class="row">

            <div class="col-lg-3">

                <div class="dashboard-card">

                    <div>

                        <h6 class="text-muted mb-2">Total Cars</h6>

                        <h2 class="fw-bold">{{ $car_count }}</h2>

                        <small class="text-success">
                            <i class="bi bi-arrow-up"></i>
                            Available Cars
                        </small>

                    </div>

                    <i class="bi bi-car-front-fill"></i>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="dashboard-card">

                    <div>

                        <h6 class="text-muted mb-2">Total Brands</h6>

                        <h2 class="fw-bold">{{ $brand_count }}</h2>

                        <small class="text-success">
                            <i class="bi bi-arrow-up"></i>
                            Available Brands
                        </small>



                    </div>

                    <i class="bi bi-tags-fill"></i>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="dashboard-card">

                    <div>
                        <h6 class="text-muted mb-2">Total Messages</h6>

                        <h2 class="fw-bold">{{ $contact_count }}</h2>

                        <small class="text-success">
                            <i class="bi bi-arrow-up"></i>
                            Available Messages
                        </small>





                    </div>

                    <i class="bi bi-envelope-fill"></i>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="dashboard-card">

                    <div>

                        <h6 class="text-muted mb-2">Booking Request</h6>

                        <h2 class="fw-bold">{{ $booking_count }}</h2>

                        <small class="text-success">
                            <i class="bi bi-arrow-up"></i>
                            Available Booking
                        </small>


                    </div>

                    <i class="bi bi-calendar-check-fill"></i>

                </div>

            </div>

        </div>

        <div class="row mt-4">

            <!-- Latest Sell Requests -->
            <div class="col-lg-8">

                <div class="dashboard-box">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4>Latest Sell Requests</h4>

                        <a href="{{ route('latestcar') }}" class="btn btn-dashboard">
                            View All
                        </a>
                    </div>

                    <table class="table align-middle">

                        <thead>

                            <tr>
                                <th>Customer</th>
                                <th>Car</th>
                                <th>Price</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>
                            @foreach ($latest_sell_car as $latestsell_car)
                                <tr>

                                    <td>{{ $latestsell_car->name }}</td>

                                    <td>{{ $latestsell_car->car_brand }}</td>

                                    <td>{{ $latestsell_car->price }}</td>

                                    <td>
                                        @if ($latestsell_car->status == 1)
                                            <span class="status status-success">
                                                Approved
                                            </span>
                                        @else
                                            <span class="status status-danger">
                                                Pending
                                            </span>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach




                        </tbody>

                    </table>

                </div>

            </div>

            <!-- Quick Actions -->
            <div class="col-lg-4">

                <div class="dashboard-box">

                    <h4 class="mb-4">
                        Quick Actions
                    </h4>

                    <div class="d-grid gap-3">

                        <a href="{{route('dashboard.cars.create')}}" class="btn-dashboard text-center">
                            <i class="bi bi-plus-circle"></i>
                            Add New Car
                        </a>

                        <a href="{{route('dashboard.brand.create')}}" class="btn-dashboard text-center">
                            <i class="bi bi-tags"></i>
                            Add Brand
                        </a>

                        <a href="{{route('dashboard.testimonial.create')}}" class="btn-dashboard text-center">
                            <i class="bi bi-chat-square-text"></i>
                            Add Testimonial
                        </a>

                        <a href="{{route('dashboard.hero-section.index')}}" class="btn-dashboard text-center">
                            <i class="bi bi-images"></i>
                            Edit Hero Section
                        </a>

                    </div>

                </div>

            </div>

        </div>

        <div class="row mt-4">

            <div class="dashboard-box">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4>
                        <i class="bi bi-chat-dots-fill text-primary me-2"></i>
                        Latest Messages
                    </h4>

                    <a href="{{route('dashboard.contact.index')}}" class="btn btn-dashboard">
                        View All
                    </a>

                </div>

                @foreach ($latest_conntact as $contact)
                    <div class="message-item">

                        <div class="message-avatar">

                            {{ strtoupper(substr($contact->name, 0, 1)) }}

                        </div>

                        <div class="message-content">

                            <h6>

                                {{ $contact->name }}

                            </h6>

                            <small>

                                {{ $contact->email }}

                            </small>

                            <p>

                                {{ Str::limit($contact->message, 60) }}

                            </p>

                        </div>

                        <div class="message-time">

                            {{ $contact->created_at->diffForHumans() }}

                        </div>

                    </div>
                @endforeach

            </div>

            <div class="dashboard-box">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h4>

                        <i class="bi bi-calendar-check-fill text-success me-2"></i>

                        Latest Bookings

                    </h4>

                    <a href="#" class="btn btn-dashboard">

                        View All

                    </a>

                </div>
                

                @foreach ($latest_booking as $booking)
                @if ($booking->car)
                      <div class="booking-card">

                        <div class="booking-icon">

                            <i class="bi bi-car-front-fill"></i>

                        </div>

                        <div class="booking-content">

                            <h6>

                                {{ $booking->user->name }}

                            </h6>

                            <span>

                                {{ $booking->car->brand->name ?? 'deleted brand ' }}

                                -

                                {{ $booking->car->name }}

                            </span>

                        </div>

                        <div>

                            <small>

                                {{ $booking->created_at->diffForHumans() }}

                            </small>

                        </div>

                    </div>
                @else
                    <span class="text-danger">Deleted Car</span>

                @endif
                  
                @endforeach

            </div>

        </div>
        <div class="row mt-4">

            <div class="col-12">

                <div class="dashboard-box">

                    <div class="d-flex justify-content-between mb-4">

                        <h4>

                            Latest Cars

                        </h4>

                        <a href="{{ route('latestcar') }}" class="btn btn-dashboard">

                            View All

                        </a>

                    </div>

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>

                                <th>Image</th>

                                <th>Car</th>

                                <th>Brand</th>

                                <th>Price</th>

                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>
                            @foreach ($latest_cars as $car)
                         
                              
                                <tr>

                                    <td>
                                       

                                        @if ($car->carimages->isNotEmpty())
                                            <img src="{{asset('uploads/'.$car->carimages->first()->path)}}" class="rounded">
                                        @else
                                            <img src="{{ asset('not avaialble.png') }}" class="rounded">
                                        @endif
                                    </td>

                                    <td>{{ $car->name }}</td>

                                    <td>{{ $car->brand->name ?? 'deleted brand '}}</td>

                                    <td>{{ $car->price }}</td>

                                    <td>
                                        @if ($car->status == 1)
                                            <span class="status status-success">
                                                Available
                                            </span>
                                        @else
                                            <span class="status status-danger">
                                                Not Available
                                            </span>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach

                            </tr>



                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>
@endsection
