@extends('layouts.layout-admin-dashboard.app')

@section('title', 'User Details')

@section('body')

<div class="admin-user-details">

    {{-- =====================================================
         PAGE HEADER
    ====================================================== --}}

    <div class="admin-page-header">

        <div>
            <span class="admin-page-label">
                USER MANAGEMENT
            </span>

            <h1>
                User Details
            </h1>

            <p>
                View user information, activity and requests.
            </p>
        </div>

        <a href="{{route('dashboard.users.index') }}" class="admin-back-btn">
            <i class="bi bi-arrow-left"></i>
            Back to Users
        </a>

    </div>


    {{-- =====================================================
         USER PROFILE
    ====================================================== --}}

    <div class="row g-4">


        {{-- =================================================
             PROFILE CARD
        ================================================== --}}

        <div class="col-xl-4">

            <div class="admin-user-profile-card">

                {{-- Avatar --}}

                <div class="admin-user-avatar-large">

                    @if ($user->image)

                        <img
                            src="{{ asset('storage/' . $user->image) }}"
                            alt="{{ $user->name }}"
                        >

                    @else

                        <img
                            src="{{ asset('assets/images/7mody&gogo.jpg') }}"
                            alt="{{ $user->name }}"
                        >

                    @endif

                </div>


                <h2>
                    {{ $user->name }}
                </h2>

                <span class="admin-user-role">
                    Customer
                </span>


                {{-- Status --}}

                <div class="admin-user-status-box">

                    <span>
                        Account Status
                    </span>

                    @if ($user->status)

                        <strong class="status-active">
                            <i class="bi bi-check-circle-fill"></i>
                            Active
                        </strong>

                    @else

                        <strong class="status-blocked">
                            <i class="bi bi-slash-circle-fill"></i>
                            Blocked
                        </strong>

                    @endif

                </div>


                {{-- Block / Unblock Button --}}

                <form action="{{route('dashboard.user.echange.Status',$user->id)}}" method="POST">

                    @csrf

                    @method('PATCH')

                    @if ($user->status)

                        <button
                            type="submit"
                            class="admin-block-btn"
                        >
                            <i class="bi bi-slash-circle"></i>
                            Block User
                        </button>

                    @else

                        <button
                            type="submit"
                            class="admin-unblock-btn"
                        >
                            <i class="bi bi-check-circle"></i>
                            Unblock User
                        </button>

                    @endif

                </form>

            </div>

        </div>



        {{-- =================================================
             USER INFORMATION
        ================================================== --}}

        <div class="col-xl-8">

            <div class="admin-details-card">

                <div class="admin-details-card-header">

                    <div>
                        <span>
                            PERSONAL INFORMATION
                        </span>

                        <h3>
                            Account Information
                        </h3>
                    </div>

                    <i class="bi bi-person-vcard"></i>

                </div>


                <div class="admin-user-info-grid">


                    {{-- Name --}}

                    <div class="admin-info-item">

                        <div class="admin-info-icon">
                            <i class="bi bi-person"></i>
                        </div>

                        <div>
                            <span>Full Name</span>
                            <strong>{{ $user->name }}</strong>
                        </div>

                    </div>


                    {{-- Email --}}

                    <div class="admin-info-item">

                        <div class="admin-info-icon">
                            <i class="bi bi-envelope"></i>
                        </div>

                        <div>
                            <span>Email Address</span>
                            <strong>{{ $user->email }}</strong>
                        </div>

                    </div>


                    {{-- Phone --}}

                    <div class="admin-info-item">

                        <div class="admin-info-icon">
                            <i class="bi bi-telephone"></i>
                        </div>

                        <div>
                            <span>Phone Number</span>
                            <strong>{{ $user->phone }}</strong>
                        </div>

                    </div>


                    {{-- Address --}}

                    <div class="admin-info-item">

                        <div class="admin-info-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>

                        <div>
                            <span>Address</span>
                            <strong>{{ $user->address }}</strong>
                        </div>

                    </div>


                    {{-- Registered --}}

                    <div class="admin-info-item">

                        <div class="admin-info-icon">
                            <i class="bi bi-calendar3"></i>
                        </div>

                        <div>
                            <span>Registered At</span>
                            <strong>
                                {{ $user->created_at->format('M d, Y') }}
                            </strong>
                        </div>

                    </div>


                    {{-- User ID --}}

                    <div class="admin-info-item">

                        <div class="admin-info-icon">
                            <i class="bi bi-hash"></i>
                        </div>

                        <div>
                            <span>User ID</span>
                            <strong>
                                #{{ $user->id }}
                            </strong>
                        </div>

                    </div>


                </div>

            </div>



            {{-- =================================================
                 ACTIVITY SUMMARY
            ================================================== --}}

            <div class="row g-3 mt-1">


                {{-- Bookings --}}

                <div class="col-md-4">

                    <div class="admin-activity-card">

                        <div class="admin-activity-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>

                        <div>

                            <span>
                                Purchase / Booking
                            </span>

                            <strong>
                                {{ $user->bookingRequests->count() ?? 0 }}
                            </strong>

                        </div>

                    </div>

                </div>


               


              

            </div>

        </div>

    </div>



    {{-- =====================================================
         BOOKINGS
    ====================================================== --}}

    <div class="admin-details-card mt-4">

        <div class="admin-details-card-header">

            <div>
                <span>
                    PURCHASE ACTIVITY
                </span>

                <h3>
                    Booking Requests
                </h3>
            </div>

            <i class="bi bi-calendar-check"></i>

        </div>


        @if ($user->bookingRequests->count())

            <div class="admin-request-list">

                @foreach ($user->bookings as $booking)

                    <div class="admin-request-item">

                        <div class="admin-request-car">

                            <div class="admin-request-car-icon">
                                <i class="bi bi-car-front-fill"></i>
                            </div>

                            <div>

                                <strong>
                                    {{ $booking->car->name ?? 'Car Name' }}
                                </strong>

                                <span>
                                    Booking #{{ $booking->id }}
                                </span>

                            </div>

                        </div>


                        <div class="admin-request-date">

                            <span>
                                Booking Date
                            </span>

                            <strong>
                                {{ $booking->created_at->format('M d, Y') }}
                            </strong>

                        </div>


                        <span class="admin-request-status pending">
                            Pending
                        </span>

                    </div>

                @endforeach

            </div>

        @else

            <div class="admin-empty-state">

                <i class="bi bi-calendar-x"></i>

                <h4>
                    No Booking Requests
                </h4>

                <p>
                    This user has not submitted any booking requests yet.
                </p>

            </div>

        @endif

    </div>



   


</div>

@endsection