@extends('layouts.user-dashboard.app')

@section('title', 'My Sell Requests')

@section('body')

<div class="sell-requests-page">

    {{-- Header --}}
    <div class="sell-requests-header">

        <div>
            <span class="sell-page-subtitle">SELL YOUR CAR</span>

            <h1>My Sell Requests</h1>

            <p>
                Track and manage all your car selling requests in one place.
            </p>
        </div>

        <a href="{{ route('sellform') }}" class="sell-new-request-btn">
            <i class="bi bi-plus-lg"></i>
            Sell Your Car
        </a>

    </div>


    {{-- Statistics --}}
    <div class="sell-request-stats">

        <div class="sell-stat-card">

            <div class="sell-stat-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <div>
                <span>Total Requests</span>

                <strong>
                    {{ auth()->user()->SellRequests->count() }}
                </strong>
            </div>

        </div>


        <div class="sell-stat-card">

            <div class="sell-stat-icon pending-icon">
                <i class="bi bi-clock-history"></i>
            </div>

            <div>
                <span>Pending</span>

                <strong>
                    {{ auth()->user()->SellRequests->where('status', 0)->count() }}
                </strong>
            </div>

        </div>


        <div class="sell-stat-card">

            <div class="sell-stat-icon approved-icon">
                <i class="bi bi-check-circle"></i>
            </div>

            <div>
                <span>Approved</span>

                <strong>
                    {{ auth()->user()->SellRequests->where('status', 1)->count() }}
                </strong>
            </div>

        </div>


        <div class="sell-stat-card">

            <div class="sell-stat-icon rejected-icon">
                <i class="bi bi-x-circle"></i>
            </div>

            <div>
                <span>Rejected</span>

                <strong>
                    {{ auth()->user()->SellRequests->where('status', 2)->count() }}
                </strong>
            </div>

        </div>

    </div>


    {{-- Requests --}}
    <div class="sell-requests-card">

        <div class="sell-requests-card-header">

            <div>

                <h3>
                    My Requests
                </h3>

                <p>
                    All your submitted car selling requests
                </p>

            </div>


            {{-- FILTER --}}
            <select
                class="sell-request-filter"
                id="sellRequestFilter"
            >

                <option value="all">
                    All Requests
                </option>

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


        {{-- REQUEST LIST --}}
        <div class="sell-request-list">

            @forelse (auth()->user()->SellRequests as $sellrequest)

                <div
                    class="sell-request-item"
                    data-status="{{ $sellrequest->status }}"
                >


                    {{-- IMAGE --}}
                    <img
                        src="{{asset('uploads/' . optional($sellrequest->sellImages->first())->image_path) }}"
                        alt="{{ $sellrequest->car_name }}"
                    >


                    {{-- CAR INFO --}}
                    <div class="sell-car-info">

                        <span class="sell-request-number">
                            {{ $loop->iteration }}
                        </span>

                        <h4>
                            {{ $sellrequest->car_name }}
                        </h4>

                        <div class="sell-car-details">

                            <span>

                                <i class="bi bi-calendar3"></i>

                                {{ $sellrequest->year }}

                            </span>


                            <span>

                                <i class="bi bi-gear"></i>

                                {{ $sellrequest->transmission }}

                            </span>


                            <span>

                                <i class="bi bi-fuel-pump"></i>

                                {{ $sellrequest->fuel_type }}

                            </span>

                        </div>

                    </div>


                    {{-- PRICE --}}
                    <div class="sell-price">

                        <span>
                            Expected Price
                        </span>

                        <strong>

                            {{ number_format($sellrequest->price, 2) }}

                            <small>
                                EGP
                            </small>

                        </strong>

                    </div>


                    {{-- DATE --}}
                    <div class="sell-request-date">

                        <span>
                            Submitted
                        </span>

                        <strong>
                            {{ $sellrequest->created_at->format('d M Y') }}
                        </strong>

                    </div>


                    {{-- STATUS --}}
                    <div>

                        @if($sellrequest->status == 0)

                            <span class="sellrequest-status status-pending">

                                <i class="bi bi-clock"></i>

                                Pending

                            </span>

                        @elseif($sellrequest->status == 1)

                            <span class="sellrequest-status status-approved">

                                <i class="bi bi-check-circle"></i>

                                Approved

                            </span>

                        @elseif($sellrequest->status == 2)

                            <span class="sellrequest-status status-rejected">

                                <i class="bi bi-x-circle"></i>

                                Rejected

                            </span>

                        @endif

                    </div>


                    {{-- VIEW DETAILS --}}
                    <a
                        href="{{route('dashboard.user.sell.cardetails',$sellrequest->id)}}"
                        class="sell-view-btn"
                    >

                        View Details

                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            @empty

                <div class="text-center py-5">

                    <i class="bi bi-inbox fs-1 text-muted"></i>

                    <h5 class="mt-3">
                        No Sell Requests
                    </h5>

                    <p class="text-muted">
                        You haven't submitted any car selling requests yet.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection


@push('js')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const filter =
        document.getElementById('sellRequestFilter');

    const requests =
        document.querySelectorAll('.sell-request-item');


    filter.addEventListener('change', function () {

        const selectedStatus =
            this.value;


        requests.forEach(function (request) {

            const requestStatus =
                request.dataset.status;


            /*
            |--------------------------------------------------------------------------
            | SHOW ALL
            |--------------------------------------------------------------------------
            */

            if (selectedStatus === 'all') {

                request.style.display = '';

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | SHOW SELECTED STATUS
            |--------------------------------------------------------------------------
            */

            if (requestStatus === selectedStatus) {

                request.style.display = '';

            }

            else {

                request.style.display = 'none';

            }

        });

    });

});

</script>

@endpush