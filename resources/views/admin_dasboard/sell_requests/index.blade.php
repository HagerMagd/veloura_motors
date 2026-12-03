@extends('layouts.layout-admin-dashboard.app')

@section('body')

<div class="container-fluid sell-requests-page">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="mb-1">
                Sell Requests
            </h2>

            <p class="text-muted mb-0">
                Manage vehicle selling requests submitted by customers
            </p>

        </div>

        <span class="badge bg-dark px-3 py-2">
            {{ $sell_requests->total() }}
        </span>

    </div>



    {{-- =========================================================
         REQUESTS BOX
    ========================================================== --}}

    <div class="dashboard-box">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h4 class="mb-1">
                    <i class="bi bi-car-front me-2"></i>
                    Vehicle Sell Requests
                </h4>

                <small class="text-muted">
                    Review customer vehicle submissions
                </small>

            </div>

        </div>



        {{-- =====================================================
             TABLE
        ====================================================== --}}

        <div class="table-responsive sell-requests-table-wrapper">

            <table class="table sell-requests-table align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Customer</th>

                        <th>Brand</th>

                        <th>Year</th>

                        <th>Price</th>

                        <th>Status</th>

                        <th class="text-center">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($sell_requests as $sell_request)

                        <tr>

                            {{-- ID --}}

                            <td>
                                {{ $loop->iteration }}
                            </td>



                            {{-- CUSTOMER --}}

                            <td>

                                <div class="sell-request-customer">

                                    <div class="sell-request-avatar">

                                        {{ strtoupper(substr($sell_request->name, 0, 1)) }}

                                    </div>

                                    <div class="sell-request-customer-info">

                                        <strong>
                                            {{ $sell_request->name }}
                                        </strong>

                                        <small>
                                            {{ $sell_request->phone }}
                                        </small>

                                    </div>

                                </div>

                            </td>



                            {{-- VEHICLE --}}

                            <td>

                                <div class="sell-request-vehicle">

                                    <div class="sell-request-vehicle-icon">

                                        <i class="bi bi-car-front"></i>

                                    </div>

                                    <div class="sell-request-vehicle-info">

                                        <strong>
                                            {{ $sell_request->car_name }}
                                        </strong>

                                        <small>
                                            {{ $sell_request->car_brand }}
                                        </small>

                                    </div>

                                </div>

                            </td>



                            {{-- YEAR --}}

                            <td>
                                {{ $sell_request->year }}
                            </td>



                            {{-- PRICE --}}

                            <td>

                                <strong class="sell-request-price">

                                    ${{ number_format($sell_request->price, 2) }}

                                </strong>

                            </td>



                            {{-- STATUS --}}

                            <td>

                                @if($sell_request->status == 0)

                                    <span class="sell-request-status pending">
                                        Pending
                                    </span>

                                @elseif($sell_request->status == 1)

                                    <span class="sell-request-status approved">
                                        Approved
                                    </span>

                                @else

                                    <span class="sell-request-status rejected">
                                        Rejected
                                    </span>

                                @endif

                            </td>



                            {{-- ACTION --}}

                            <td class="sell-request-action">

                                <div class="d-flex justify-content-center gap-2">


                                    {{-- ==========================
                                         VIEW
                                    =========================== --}}

                                    <button

                                        type="button"

                                        class="sell-request-view-btn view-request-btn"
                                        

                                        data-bs-toggle="modal"

                                        data-bs-target="#sellRequestModal"


                                        {{-- Customer --}}

                                        data-name="{{ $sell_request->name }}"
                                        data-id="{{ $sell_request->id }}"

                                        data-phone="{{ $sell_request->phone }}"


                                        {{-- Vehicle --}}

                                        data-car="{{ $sell_request->car_name }}"

                                        data-brand="{{ $sell_request->car_brand }}"

                                        data-model="{{ $sell_request->model }}"

                                        data-year="{{ $sell_request->year }}"


                                        {{-- Details --}}

                                        data-mileage="{{ $sell_request->maileage }}"

                                        data-transmission="{{ $sell_request->transmission }}"

                                        data-fuel="{{ $sell_request->fuel_type }}"


                                        {{-- Price --}}

                                        data-price="{{ number_format($sell_request->price, 2) }}"


                                        {{-- Status --}}

                                        data-status="{{ $sell_request->status }}"


                                        {{-- Message --}}

                                        data-message="{{ $sell_request->message ?? 'No message provided.' }}"


                                        {{-- Images --}}

                                        data-images='@json(

                                            $sell_request->sellImages

                                                ->map(function ($image) {

                                                    return asset(
                                                        "uploads/" . $image->image_path
                                                    );

                                                })

                                                ->values()

                                        )'
                                    >

                                        <i class="bi bi-eye"></i>

                                        View

                                    </button>



                                    {{-- ==========================
                                         CHANGE STATUS
                                    =========================== --}}

                                   <button

    type="button"

    class="btn btn-sm btn-outline-warning change-status-btn"

    data-bs-toggle="modal"

    data-bs-target="#changeStatusModal"

    data-id="{{ $sell_request->id }}"

    data-name="{{ $sell_request->name }}"

    data-status="{{ $sell_request->status }}"

    data-url="{{ route('dashboard.sell.status', $sell_request->id) }}"

>

    <i class="bi bi-arrow-repeat"></i>

    Status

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

                                <i class="bi bi-inbox fs-1 text-muted"></i>

                                <h5 class="mt-3">
                                    No Sell Requests
                                </h5>

                                <p class="text-muted mb-0">
                                    There are no vehicle sell requests yet.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>



        {{-- =========================================================
             PAGINATION
        ========================================================== --}}

        @if($sell_requests->hasPages())

            <div class="mt-4">

                {{ $sell_requests->links() }}

            </div>

        @endif

    </div>

</div>




{{-- =====================================================================
     SELL REQUEST DETAILS MODAL
====================================================================== --}}

<div
    class="modal fade"
    id="sellRequestModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-xl modal-dialog-centered">

        <div class="modal-content sell-request-modal">


            {{-- HEADER --}}

            <div class="modal-header">

                <div>

                    <h5 class="modal-title">

                        <i class="bi bi-car-front me-2"></i>

                        Sell Request Details

                    </h5>

                    <small class="text-muted">
                        Customer vehicle submission
                    </small>

                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>



            {{-- BODY --}}

            <div class="modal-body">

                <div class="row g-4">


                    {{-- =================================================
                         GALLERY
                    ================================================== --}}

                    <div class="col-lg-7">

                        <div class="request-gallery">

                            {{-- Main Image --}}

                            <div class="main-car-image">

                                <img
                                    id="mainCarImage"
                                    src=""
                                    alt="Vehicle"
                                >

                            </div>


                            {{-- Thumbnails --}}

                            <div class="car-thumbnails">

                                <img
                                    id="thumb1"
                                    src=""
                                    class="car-thumb active"
                                    alt="Vehicle image"
                                >

                                <img
                                    id="thumb2"
                                    src=""
                                    class="car-thumb"
                                    alt="Vehicle image"
                                >

                                <img
                                    id="thumb3"
                                    src=""
                                    class="car-thumb"
                                    alt="Vehicle image"
                                >

                            </div>

                        </div>

                    </div>



                    {{-- =================================================
                         VEHICLE INFORMATION
                    ================================================== --}}

                    <div class="col-lg-5">

                        <div class="request-info-card">

                            <div class="d-flex justify-content-between align-items-start mb-4">

                                <div>

                                    <small class="text-muted">
                                        Vehicle
                                    </small>

                                    <h3
                                        id="requestCar"
                                        class="mb-1"
                                    ></h3>

                                    <small
                                        id="requestBrand"
                                        class="text-muted"
                                    ></small>

                                </div>


                                <span
                                    id="requestStatus"
                                    class="sell-request-status pending"
                                ></span>

                            </div>



                            {{-- VEHICLE DETAILS --}}

                            <div class="vehicle-details-grid">

                                <div class="vehicle-detail-box">

                                    <small>
                                        Year
                                    </small>

                                    <strong id="requestYear"></strong>

                                </div>


                                <div class="vehicle-detail-box">

                                    <small>
                                        Model
                                    </small>

                                    <strong id="requestModel"></strong>

                                </div>


                                <div class="vehicle-detail-box">

                                    <small>
                                        Mileage
                                    </small>

                                    <strong id="requestMileage"></strong>

                                </div>


                                <div class="vehicle-detail-box">

                                    <small>
                                        Transmission
                                    </small>

                                    <strong id="requestTransmission"></strong>

                                </div>


                                <div class="vehicle-detail-box">

                                    <small>
                                        Fuel Type
                                    </small>

                                    <strong id="requestFuel"></strong>

                                </div>


                                <div class="vehicle-detail-box price-box">

                                    <small>
                                        Asking Price
                                    </small>

                                    <strong id="requestPrice"></strong>

                                </div>

                            </div>



                            <hr>



                            {{-- CUSTOMER INFORMATION --}}

                            <h6 class="mb-3">

                                <i class="bi bi-person me-2"></i>

                                Customer Information

                            </h6>



                            <div class="customer-detail">

                                <div class="detail-icon">
                                    <i class="bi bi-person"></i>
                                </div>

                                <div>

                                    <small>
                                        Name
                                    </small>

                                    <strong id="requestName"></strong>

                                </div>

                            </div>



                            <div class="customer-detail">

                                <div class="detail-icon">
                                    <i class="bi bi-telephone"></i>
                                </div>

                                <div>

                                    <small>
                                        Phone
                                    </small>

                                    <strong id="requestPhone"></strong>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- =================================================
                         MESSAGE
                    ================================================== --}}

                    <div class="col-12">

                        <div class="request-description">

                            <h6>

                                <i class="bi bi-chat-left-text me-2"></i>

                                Customer Message

                            </h6>

                            <p
                                id="requestMessage"
                                class="mb-0"
                            ></p>

                        </div>

                    </div>

                </div>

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




{{-- =====================================================================
     CHANGE STATUS MODAL
====================================================================== --}}

{{-- =====================================================================
     CHANGE STATUS MODAL
====================================================================== --}}

<div
    class="modal fade"
    id="changeStatusModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">


            {{-- HEADER --}}

            <div class="modal-header">

                <div>

                    <h5 class="modal-title">

                        <i class="bi bi-arrow-repeat me-2"></i>

                        Change Request Status

                    </h5>

                    <small class="text-muted">

                        Update the status of this sell request

                    </small>

                </div>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>



            {{-- FORM --}}

            <form
                id="changeStatusForm"
                method="POST"
            >

                @csrf

                @method('PATCH')


                {{-- BODY --}}

                <div class="modal-body">


                    {{-- CUSTOMER --}}

                    <div class="status-request-info">

                        <div class="status-request-icon">

                            <i class="bi bi-car-front"></i>

                        </div>


                        <div>

                            <small class="text-muted">
                                Customer
                            </small>

                            <h6
                                id="statusRequestName"
                                class="mb-0"
                            ></h6>

                        </div>

                    </div>



                    {{-- STATUS SELECT --}}

                    <div class="mb-3">

                        <label
                            class="form-label"
                            for="requestStatusSelect"
                        >

                            Request Status

                        </label>


                        <select
                            id="requestStatusSelect"
                            name="status"
                            class="form-select"
                        >

                            <option value="0">
                                Pending
                            </option>

                            <option value="1">
                                Approved
                            </option>

                            <option value="2">
                                Rejected
                            </option>

                        </select>

                    </div>



                    {{-- PREVIEW --}}

                    <div class="status-preview-box">

                        <small class="text-muted d-block mb-2">

                            New Status

                        </small>


                        <span
                            id="statusPreview"
                            class="sell-request-status pending"
                        >

                            Pending

                        </span>

                    </div>

                </div>



                {{-- FOOTER --}}

                <div class="modal-footer">


                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >

                        Cancel

                    </button>


                    <button
                        type="submit"
                        class="btn btn-dashboard"
                    >

                        <i class="bi bi-check-circle me-2"></i>

                        Update Status

                    </button>

                </div>


            </form>

        </div>

    </div>

</div>

@endsection



{{-- =====================================================================
     JAVASCRIPT
====================================================================== --}}\

@push('js')

<script>
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // VIEW REQUEST - FILL MODAL DATA
    // =====================================

    const viewButtons = document.querySelectorAll('.view-request-btn');

    const sellRequestModal = document.getElementById('sellRequestModal');

    function fillRequestModal(button) {

        document.getElementById('requestName').textContent = button.dataset.name;
        document.getElementById('requestPhone').textContent = button.dataset.phone;

        document.getElementById('requestCar').textContent = button.dataset.car;
        document.getElementById('requestBrand').textContent = button.dataset.brand;
        document.getElementById('requestYear').textContent = button.dataset.year;
        document.getElementById('requestModel').textContent = button.dataset.model;
        document.getElementById('requestMileage').textContent = button.dataset.mileage;
        document.getElementById('requestTransmission').textContent = button.dataset.transmission;
        document.getElementById('requestFuel').textContent = button.dataset.fuel;
        document.getElementById('requestPrice').textContent = '$' + button.dataset.price;

        document.getElementById('requestMessage').textContent = button.dataset.message;

        // STATUS
        const status = document.getElementById('requestStatus');

        if (button.dataset.status == 0) {
            status.textContent = 'Pending';
            status.className = 'sell-request-status pending';
        } else if (button.dataset.status == 1) {
            status.textContent = 'Approved';
            status.className = 'sell-request-status approved';
        } else {
            status.textContent = 'Rejected';
            status.className = 'sell-request-status rejected';
        }

        // IMAGES
        let images = [];

        try {
            images = JSON.parse(button.dataset.images || '[]');
        } catch (error) {
            console.error('Invalid images JSON:', error);
        }

        const mainImage = document.getElementById('mainCarImage');

        const thumbnails = [
            document.getElementById('thumb1'),
            document.getElementById('thumb2'),
            document.getElementById('thumb3')
        ];

        mainImage.removeAttribute('src');
        mainImage.style.display = 'none';

        thumbnails.forEach(function (thumb) {
            thumb.removeAttribute('src');
            thumb.style.display = 'none';
            thumb.classList.remove('active');
        });

        if (images.length > 0) {
            mainImage.src = images[0];
            mainImage.style.display = 'block';
        }

        thumbnails.forEach(function (thumb, index) {
            if (images[index]) {
                thumb.src = images[index];
                thumb.style.display = 'block';

                if (index === 0) {
                    thumb.classList.add('active');
                }
            }
        });
    }

    // NORMAL VIEW BUTTONS
    viewButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            fillRequestModal(this);
        });
    });

    // =====================================
    // OPEN REQUEST FROM NOTIFICATION
    // =====================================

    const urlParams = new URLSearchParams(window.location.search);
    const requestId = urlParams.get('sell_request_id');

    if (requestId) {

        const requestButton = Array.from(viewButtons).find(function (button) {
            return button.dataset.id === requestId;
        });

        if (requestButton) {

            fillRequestModal(requestButton);

            if (typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(sellRequestModal).show();
            }

        } else {
            console.warn('Sell request not found on this page:', requestId);
        }
    }

    // =====================================
    // THUMBNAIL CLICK
    // =====================================

    document.querySelectorAll('.car-thumb').forEach(function (thumb) {

        thumb.addEventListener('click', function () {

            if (!this.getAttribute('src')) {
                return;
            }

            document.getElementById('mainCarImage').src = this.src;

            document.querySelectorAll('.car-thumb').forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');
        });

    });

    // =====================================
    // CHANGE STATUS MODAL
    // =====================================

    const statusButtons = document.querySelectorAll('.change-status-btn');

    const statusSelect = document.getElementById('requestStatusSelect');
    const statusPreview = document.getElementById('statusPreview');
    const statusRequestName = document.getElementById('statusRequestName');
    const changeStatusForm = document.getElementById('changeStatusForm');

    function updateStatusPreview(status) {

        statusPreview.className = 'sell-request-status';

        if (status == '0') {
            statusPreview.textContent = 'Pending';
            statusPreview.classList.add('pending');
        } else if (status == '1') {
            statusPreview.textContent = 'Approved';
            statusPreview.classList.add('approved');
        } else {
            statusPreview.textContent = 'Rejected';
            statusPreview.classList.add('rejected');
        }
    }

    statusButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            statusRequestName.textContent = this.dataset.name;
            statusSelect.value = this.dataset.status;

            updateStatusPreview(this.dataset.status);

            changeStatusForm.action = this.dataset.url;
        });

    });

    statusSelect.addEventListener('change', function () {
        updateStatusPreview(this.value);
    });

});
</script>

@endpush
