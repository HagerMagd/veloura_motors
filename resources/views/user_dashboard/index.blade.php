@extends('layouts.user-dashboard.app')

@section('title', 'User-Dashboard')

@section('body')

<div class="user-dashboard">

    {{-- =====================================================
         WELCOME HEADER
    ====================================================== --}}

    <div class="user-dashboard-header">

        <div>
            <span class="user-dashboard-label">
                WELCOME BACK
            </span>

            <h1>
                Hello, {{auth()->user()->name}} 👋
            </h1>

            <p>
                Manage your bookings, favorites and car requests
                from your dashboard.
            </p>
        </div>

        <div class="user-header-date">

            <i class="bi bi-calendar3"></i>

            <div>
                <span>Today</span>
                <strong>{{now()->format('F d . Y')}}</strong>
            </div>

        </div>

    </div>



    {{-- =====================================================
         STATISTICS
    ====================================================== --}}

    <div class="row g-4 mb-4">


        {{-- BOOKINGS --}}

        <div class="col-xl-4 col-md-6">

            <div class="user-stat-card">

                <div class="user-stat-content">

                    <span>
                        MY BOOKINGS
                    </span>

                    <h2>
                        {{auth()->user()->bookingRequests->count()}}
                    </h2>

                    <small>
                        Total booking requests
                    </small>

                </div>

                <div class="user-stat-icon">

                    <i class="bi bi-calendar-check"></i>

                </div>

            </div>

        </div>



        {{-- FAVORITES --}}

        {{-- <div class="col-xl-4 col-md-6">

            <div class="user-stat-card">

                <div class="user-stat-content">

                    <span>
                        FAVORITES
                    </span>

                    <h2>
                        12
                    </h2>

                    <small>
                        Cars saved to favorites
                    </small>

                </div>

                <div class="user-stat-icon">

                    <i class="bi bi-heart"></i>

                </div>

            </div>

        </div> --}}



        {{-- SELL REQUESTS --}}

        <div class="col-xl-4 col-md-6">

            <div class="user-stat-card">

                <div class="user-stat-content">

                    <span>
                        SELL REQUESTS
                    </span>

                    <h2>
                    {{auth()->user()->SellRequests->count()}}
                    </h2>

                    <small>
                        Requests submitted
                    </small>

                </div>

                <div class="user-stat-icon">

                    <i class="bi bi-car-front"></i>

                </div>

            </div>

        </div>


    </div>



    {{-- =====================================================
         MAIN CONTENT
    ====================================================== --}}

    <div class="row g-4">


        {{-- =================================================
             RECENT BOOKINGS
        ================================================== --}}

        <div class="col-xl-8">

            <div class="user-dashboard-card">

                <div class="user-card-header">

                    <div>

                        <span class="user-section-label">
                            BOOKINGS
                        </span>

                        <h4>
                            Recent Bookings
                        </h4>

                    </div>

                    <a href="#" class="user-view-all">
                        View All
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>



                <div class="user-booking-list">


                  
                    @forelse (auth()->user()->bookingRequests as $book )
                         <div class="user-booking-item">

                        <div class="user-booking-car">

                            <div class="user-car-image">

                               @if ($book->car->carimages->isNotEmpty())

    <img
        src="{{ asset($book->car->carimages->first()->path) }}"
        alt="{{ $book->car->name }}"
    >

@else

    <img
        src="{{ asset('assets/images/default-car.jpg') }}"
        alt="{{ $book->car->name }}"
    >

@endif

                            </div>

                            <div>

                                <h6>
                                    {{$book->car->name}}
                                </h6>

                                <span>
                                    {{$book->car->year}} • {{$book->car->transmission}}
                                </span>

                            </div>

                        </div>


                        <div class="user-booking-info">

                            <span>
                                Booking Date
                            </span>

                            <strong>
                                {{$book->created_at->format('F d . Y')}}
                            </strong>

                        </div>


                        <div>

                            <span class="user-status pending">
                                {{$book->status}}
                            </span>

                        </div>


                    </div>

                    @empty
                            <div class="text-center py-4">

            <i class="bi bi-calendar-x fs-1 text-muted"></i>

            <p class="mt-2 mb-0 text-muted">
                No Booking Requests
            </p>

        </div>
                    @endforelse

                   


                





                </div>

            </div>

        </div>



        {{-- =================================================
             PROFILE CARD
        ================================================== --}}

        <div class="col-xl-4">

            <div class="user-dashboard-card user-profile-card">

                <div class="user-card-header">

                    <div>

                        <span class="user-section-label">
                            ACCOUNT
                        </span>

                        <h4>
                            My Profile
                        </h4>

                    </div>

                    <a href="#" class="user-edit-btn">

                        <i class="bi bi-pencil"></i>

                    </a>

                </div>



                <div class="user-profile-info">

                    <div class="user-profile-avatar">

                        <img
                            src="{{ asset('uploads/'.auth()->user()->image) }}"
                            alt="User"
                        >

                    </div>


                    <h5>
                        {{auth()->user()->name}}
                    </h5>

                    <span>
                        Customer
                    </span>


                    <div class="user-profile-details">

                        <div>

                            <i class="bi bi-envelope"></i>

                            <span>
                                {{auth()->user()->email}}
                            </span>

                        </div>


                        <div>

                            <i class="bi bi-telephone"></i>

                            <span>
                               {{auth()->user()->phone}}
                            </span>

                        </div>


                        <div>

                            <i class="bi bi-geo-alt"></i>

                            <span>
                                {{auth()->user()->address}}
                            </span>

                        </div>

                    </div>


                    <a href="#" class="user-profile-btn">

                        View Profile

                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>

        </div>



   


        {{-- =================================================
             SELL REQUEST
        ================================================== --}}

        <div class="col-xl-4">

            <div class="user-dashboard-card user-sell-card">

                <div class="user-card-header">

                    <div>

                        <span class="user-section-label">
                            SELL YOUR CAR
                        </span>

                        <h4>
                            Want to sell your car?
                        </h4>

                    </div>

                </div>


                <div class="user-sell-icon">

                    <i class="bi bi-car-front-fill"></i>

                </div>


                <p>
                    Submit your car details and our team
                    will review your request.
                </p>


                <a href="{{route('sellform')}}" class="user-sell-btn">

                    Sell My Car

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

        </div>


    </div>

</div>

@endsection