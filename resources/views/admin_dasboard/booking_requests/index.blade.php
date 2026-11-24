@extends('layouts.layout-admin-dashboard.app')

@section('body')

<div class="container-fluid booking-requests-page">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="mb-1">
                Booking Requests
            </h2>

            <p class="text-muted mb-0">
                Manage customer booking requests
            </p>

        </div>

        <span class="badge bg-dark px-3 py-2">
            {{ $book_requests->total() }}
        </span>

    </div>


    {{-- =========================================================
         REQUESTS BOX
    ========================================================== --}}

    <div class="dashboard-box">

        {{-- =====================================================
             BOX HEADER
        ====================================================== --}}

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h4 class="mb-1">

                    <i class="bi bi-calendar-check me-2"></i>

                    Vehicle Booking Requests

                </h4>

                <small class="text-muted">

                    Review and manage customer booking requests

                </small>

            </div>


            {{-- Search --}}

            <div>

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="bi bi-search"></i>

                    </span>

                    <input
                        type="text"
                        class="form-control"
                        placeholder="Search requests..."
                    >

                </div>

            </div>

        </div>



        {{-- =====================================================
             TABLE
        ====================================================== --}}

        <div class="table-responsive booking-requests-table-wrapper">

            <table class="table booking-requests-table align-middle">

                <thead>

                    <tr>

                        <th>
                            #
                        </th>

                        <th>
                            Customer
                        </th>

                        <th>
                            Vehicle
                        </th>

                        <th>
                            Message
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Date
                        </th>

                        <th class="text-center">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($book_requests as $book_request)

                        <tr>

                            {{-- =================================================
                                 ID
                            ================================================== --}}

                            <td>

                                <strong>
                                    {{ $loop->iteration }}
                                </strong>

                            </td>


                            {{-- =================================================
                                 CUSTOMER
                            ================================================== --}}

                            <td>

                                <div class="booking-customer">

                                    <div class="booking-customer-avatar">

                                        {{ strtoupper(substr($book_request->user->name, 0, 1)) }}

                                    </div>


                                    <div class="booking-customer-info">

                                        <strong>
                                            {{ $book_request->user->name }}
                                        </strong>

                                        <small>
                                            {{ $book_request->user->email }}
                                        </small>

                                    </div>

                                </div>

                            </td>


                            {{-- =================================================
                                 VEHICLE
                            ================================================== --}}

                            <td>

                                <div class="booking-vehicle">

                                    <div class="booking-vehicle-icon">

                                        <i class="bi bi-car-front"></i>

                                    </div>


                                    <div>

                                        <strong>
                                            {{ $book_request->car->name }}
                                        </strong>

                                        <small>
                                            {{ $book_request->car->brand->name }}
                                        </small>

                                    </div>

                                </div>

                            </td>


                            {{-- =================================================
                                 MESSAGE
                            ================================================== --}}

                            <td>

                                <span class="booking-message">

                                    {{ $book_request->messege }}

                                </span>

                            </td>


                            {{-- =================================================
                                 STATUS
                            ================================================== --}}

                            <td>

                                @if($book_request->status == 'pending')

                                    <span class="sell-request-status pending">
                                        Pending
                                    </span>

                                @elseif($book_request->status == 'approved')

                                    <span class="sell-request-status approved">
                                        Approved
                                    </span>

                                @else

                                    <span class="sell-request-status rejected">
                                        Rejected
                                    </span>

                                @endif

                            </td>


                            {{-- =================================================
                                 DATE
                            ================================================== --}}

                            <td>

                                <strong>
                                    {{ $book_request->created_at->format('d M Y') }}
                                </strong>

                                <small class="d-block text-muted">

                                    {{ $book_request->created_at->format('h:i A') }}

                                </small>

                            </td>


                            {{-- =================================================
                                 ACTION
                            ================================================== --}}

                            <td class="text-center">

                                <div class="d-flex justify-content-center gap-2">


                                    {{-- VIEW --}}

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#bookingRequestModal{{ $book_request->id }}"
                                    >

                                        <i class="bi bi-eye"></i>

                                        View

                                    </button>


                                    


                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="text-center py-5"
                            >

                                <i
                                    class="bi bi-calendar-x"
                                    style="font-size: 40px; color:#aaa;"
                                ></i>

                                <h5 class="mt-3">
                                    No Booking Requests
                                </h5>

                                <p class="text-muted mb-0">
                                    There are no booking requests at the moment.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>


            {{-- =====================================================
                 PAGINATION
            ====================================================== --}}

            <div class="mt-4">

                {{ $book_requests->links() }}

            </div>

        </div>

    </div>

</div>



{{-- =========================================================
     BOOKING REQUEST MODALS
========================================================== --}}

@foreach ($book_requests as $book_request)

    <div
        class="modal fade"
        id="bookingRequestModal{{ $book_request->id }}"
        tabindex="-1"
        aria-labelledby="bookingRequestModalLabel{{ $book_request->id }}"
        aria-hidden="true"
    >

        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content booking-request-modal">


                {{-- =================================================
                     MODAL HEADER
                ================================================== --}}

                <div class="modal-header">

                    <div>

                        <h5
                            class="modal-title"
                            id="bookingRequestModalLabel{{ $book_request->id }}"
                        >

                            <i class="bi bi-calendar-check me-2"></i>

                            Booking Request #{{ $book_request->id }}

                        </h5>

                        <small class="text-muted">

                            Booking request details

                        </small>

                    </div>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>

                </div>



                {{-- =================================================
                     MODAL BODY
                ================================================== --}}

                <div class="modal-body">

                    <div class="row g-4">


                        {{-- =================================================
                             CUSTOMER
                        ================================================== --}}

                        <div class="col-md-6">

                            <div class="booking-detail-card">

                                <h6>

                                    <i class="bi bi-person"></i>

                                    Customer

                                </h6>


                                <div class="booking-detail-item">

                                    <small>
                                        Name
                                    </small>

                                    <strong>
                                        {{ $book_request->user->name }}
                                    </strong>

                                </div>


                                <div class="booking-detail-item">

                                    <small>
                                        Email
                                    </small>

                                    <strong>
                                        {{ $book_request->user->email }}
                                    </strong>

                                </div>

                            </div>

                        </div>



                        {{-- =================================================
                             VEHICLE
                        ================================================== --}}

                        <div class="col-md-6">

                            <div class="booking-detail-card">

                                <h6>

                                    <i class="bi bi-car-front"></i>

                                    Vehicle

                                </h6>


                                <div class="booking-detail-item">

                                    <small>
                                        Car Details
                                    </small>

                                    <strong>
                                       <strong>
                                       <a
    href="{{route('dashboard.booking.show.car',$book_request->id)}}"
    class="btn btn-sm btn-outline-dashboard mt-3"
>
    <i class="bi bi-car-front me-1"></i>
    View {{ $book_request->car->name }}
</a>
                                    </strong>
                                    </strong>

                                </div>


                                <div class="booking-detail-item">

                                    <small>
                                        Brand
                                    </small>

                                    <strong>
                                        {{ $book_request->car->brand->name }}
                                    </strong>

                                </div>

                            </div>

                        </div>



                        {{-- =================================================
                             MESSAGE
                        ================================================== --}}

                        <div class="col-12">

                            <div class="booking-message-box">

                                <h6>

                                    <i class="bi bi-chat-left-text"></i>

                                    Customer Message

                                </h6>


                                <p>

                                    {{ $book_request->messege }}

                                </p>

                            </div>

                        </div>



                        {{-- =================================================
                             STATUS
                        ================================================== --}}

                        <div class="col-md-6">

                            <div class="booking-detail-card">

                                <h6>

                                    <i class="bi bi-info-circle"></i>

                                    Status

                                </h6>


                                @if($book_request->status == 'pending')

                                    <span class="sell-request-status pending">
                                        Pending
                                    </span>

                                @elseif($book_request->status == 'approved')

                                    <span class="sell-request-status approved">
                                        Approved
                                    </span>

                                @else

                                    <span class="sell-request-status rejected">
                                        Rejected
                                    </span>

                                @endif

                            </div>

                        </div>



                        {{-- =================================================
                             DATE
                        ================================================== --}}

                        <div class="col-md-6">

                            <div class="booking-detail-card">

                                <h6>

                                    <i class="bi bi-calendar3"></i>

                                    Request Date

                                </h6>


                                <strong>

                                    {{ $book_request->created_at->format('d M Y') }}

                                </strong>


                                <small>

                                    {{ $book_request->created_at->format('h:i A') }}

                                </small>

                            </div>

                        </div>


                    </div>

                </div>



                {{-- =================================================
                     MODAL FOOTER
                ================================================== --}}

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

@endforeach

@endsection