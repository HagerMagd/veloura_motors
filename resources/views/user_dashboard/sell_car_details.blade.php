@extends('layouts.user-dashboard.app')
@section('title', 'Sell Request Details')
@section('body')
<div class="sell-details-page"> 

    {{-- =========================
        TOP HEADER
    ========================== --}}
    <div class="sell-details-header">
        <div> 
            <a href="{{route('dashboard.user.sell')}}" class="sell-back-link">
                <i class="bi bi-arrow-left"></i>
                Back to My Sell Requests
            </a>

            <span class="sell-page-subtitle">
                SELL REQUEST
            </span>

            <h1>{{$sell_car->car_brand}}</h1>
            <p>
               {{$sell_car->car_name}}
            </p>

        </div>


       {{-- Header Actions --}}
<div class="sell-details-header-actions">
        @if ($sell_car->status == 0)
            {{-- Edit --}}
    <a href="{{route('dashboard.user.sell.edit',$sell_car->id)}}" class="sell-request-action edit-action">
        <i class="bi bi-pencil"></i>
        <span>Edit Request</span>
    </a>

  
    {{-- Delete --}}
<form action="{{ route('dashboard.user.sell.Delete', $sell_car->id) }}" method="POST"
      onsubmit="return confirm('Are you sure you want to delete this request?');">

    @csrf
    @method('DELETE')

    <button type="submit" class="sell-request-action delete-action">
        <i class="bi bi-trash3"></i>
        <span>Delete Request</span>
    </button>

</form>
            
        @endif

    {{-- Status --}}
    <div class="sell-details-status
        @if($sell_car->status == 0)
            pending
        @elseif($sell_car->status == 1)
            approved
        @elseif($sell_car->status == 2)
            rejected
        @endif
    ">

        <span></span>

        @if($sell_car->status == 0)
            Pending Review
        @elseif($sell_car->status == 1)
            Approved
        @elseif($sell_car->status == 2)
            Rejected
        @endif

    </div>

</div>

    </div>


    {{-- =========================
        MAIN CONTENT
    ========================== --}}
    <div class="sell-details-layout">


        {{-- =========================
            LEFT SIDE
        ========================== --}}
        <div class="sell-details-main">


            {{-- Car Images --}}
            <div class="sell-details-card">

                <div class="sell-details-card-header">

                    <div>
                        <h3>Vehicle Photos</h3>

                        <p>
                            Photos submitted with your sell request
                        </p>
                    </div>

                    <span class="photos-count">
                        {{$sell_car->sellImages->count()}}
                    </span>

                </div>


                <div class="sell-details-gallery">

    {{-- Main Image --}}
    <div class="gallery-main">
        <img
            src="{{ asset('uploads/' . optional($sell_car->sellImages->first())->image_path) }}"
            alt="{{ $sell_car->car_name }}"
        >
    </div>


    {{-- Thumbnails --}}
    <div class="gallery-thumbnails">

        @forelse ($sell_car->sellImages->skip(1) as $image)

            <div class="gallery-thumb {{ $loop->first ? 'active' : '' }}">

                <img
                    src="{{ asset('uploads/' . $image->image_path) }}"
                    alt="{{ $sell_car->car_name }}"
                >

            </div>

        @empty

            <div class="gallery-no-images">
                No images available
            </div>

        @endforelse

    </div>

</div>

            </div>


            {{-- Vehicle Information --}}
            <div class="sell-details-card">

                <div class="sell-details-card-header">

                    <div>

                        <h3>Vehicle Information</h3>

                        <p>
                            Details about the vehicle you submitted
                        </p>

                    </div>

                </div>


                <div class="vehicle-info-grid">

                    <div class="vehicle-info-item">

                        <span>
                            <i class="bi bi-car-front"></i>
                            Car Name
                        </span>

                        <strong>
                            {{ $sell_car->car_name }}
                        </strong>

                    </div>


                    <div class="vehicle-info-item">

                        <span>
                            <i class="bi bi-building"></i>
                            Brand
                        </span>

                        <strong>
{{ $sell_car->car_brand }}                        </strong>

                    </div>


                    <div class="vehicle-info-item">

                        <span>
                            <i class="bi bi-calendar3"></i>
                            Model Year
                        </span>

                        <strong>
                            {{ $sell_car->year }}
                        </strong>

                    </div>


                    <div class="vehicle-info-item">

                        <span>
                            <i class="bi bi-speedometer2"></i>
                            Mileage
                        </span>

                        <strong>
                            {{ $sell_car->maileage }}
                        </strong>

                    </div>


                    <div class="vehicle-info-item">

                        <span>
                            <i class="bi bi-gear"></i>
                            Transmission
                        </span>

                        <strong>
                             {{ $sell_car->transmission }}
                        </strong>

                    </div>


                    <div class="vehicle-info-item">

                        <span>
                            <i class="bi bi-fuel-pump"></i>
                            Fuel Type
                        </span>

                        <strong>
                             {{ $sell_car->fuel_type }}
                            
                        </strong>

                    </div>

                </div>

            </div>

            {{-- Interested Buyers --}}
@if ($sell_car->status == 1)

    <div class="sell-details-card mt-4">

        <div class="sell-details-card-header">
            <div>
                <h4 class="mb-1">
                    <i class="bi bi-people me-2"></i>
                    Interested Buyers
                </h4>

                <p class="text-muted mb-0">
                    People who are interested in buying your car
                </p>
            </div>

            <span class="buyers-count">
                0
            </span>
        </div>

        {{-- Empty State --}}
        <div class="buyers-empty-state">

            <div class="buyers-empty-icon">
                <i class="bi bi-person-plus"></i>
            </div>

            <h5>No Interested Buyers Yet</h5>

            <p>
                When someone is interested in buying this car,
                their request will appear here.
            </p>

        </div>

    </div>

@endif


            {{-- Message --}}

            @if ($sell_car->message)
                <div class="sell-details-card">

                <div class="sell-details-card-header">

                    <div>

                        <h3>Your Message</h3>

                        <p>
                            Additional information you provided
                        </p>

                    </div>

                </div>


                <div class="sell-user-message">

                    <p>

                          {{$sell_car->message}}
                        
                        
                    </p>

                </div>

            </div>
            @else
                 <div class="sell-no-message-icon">
        <i class="bi bi-chat-left-text"></i>
    </div>

    <div>
        <h5>No Message Provided</h5>

        <p>
            You didn't provide any additional information for this request.
        </p>
    </div>

</div>
                            
                        
           


        </div>

            @endif
                          
                       
            




                     
    


        {{-- =========================
            RIGHT SIDE
        ========================== --}}
        <div class="sell-details-sidebar">


            {{-- Request Summary --}}
            <div class="sell-details-card">

                <div class="sell-details-card-header">

                    <div>

                        <h3>Request Summary</h3>

                    </div>

                </div>


                <div class="request-summary-list">

                    <div>

                        <span>
                            Request ID
                        </span>

                        <strong>
                         # {{$sell_car->id}}
                        </strong>

                    </div>


                    <div>

                        <span>
                            Submitted
                        </span>

                        <strong>
                        {{$sell_car->created_at->format('d M , Y')}}
                        </strong>

                    </div>


                    <div>

                        <span>
                            Expected Price
                        </span>

                        <strong class="request-price">
                         {{$sell_car->price}}
                        </strong>

                    </div>


                   <div>

    <span>
        Current Status
    </span>

    @if($sell_car->status == 0)

        <strong class="status-text pending-text">
            Pending Review
        </strong>

    @elseif($sell_car->status == 1)

        <strong class="status-text approved-text">
            Approved
        </strong>

    @elseif($sell_car->status == 2)

        <strong class="status-text rejected-text">
            Rejected
        </strong>

    @endif

</div>

                </div>

            </div>


            {{-- Request Timeline --}}
            <div class="sell-details-card">

                <div class="sell-details-card-header">

                    <div>

                        <h3>Request Status</h3>

                        <p>
                            Track your request progress
                        </p>

                    </div>

                </div>


                <div class="request-timeline">


                    {{-- Submitted --}}
                    <div class="timeline-item completed">

                        <div class="timeline-icon">

                            <i class="bi bi-check-lg"></i>

                        </div>

                        <div>

                            <strong>
                                Request Submitted
                            </strong>

                            <span>
                                 {{$sell_car->created_at->format('d M , Y')}}
                            </span>

                        </div>

                    </div>


                    {{-- Under Review --}}
                    <div class="timeline-item active">

                        <div class="timeline-icon">

                            <i class="bi bi-clock"></i>

                        </div>

                        <div>

                            <strong>
                                Under Review
                            </strong>

                            <span>
                                Our team is reviewing your request
                            </span>

                        </div>

                    </div>


                    {{-- Approved --}}
                    <div class="timeline-item">

                        <div class="timeline-icon">

                            <i class="bi bi-check-lg"></i>

                        </div>

                        <div>

                            <strong>
                                Decision
                            </strong>

                            <span>
                                Waiting for review completion
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Help Card --}}
            <div class="sell-help-card">

                <div class="sell-help-icon">

                    <i class="bi bi-headset"></i>

                </div>

                <div>

                    <h4>Need Help?</h4>

                    <p>
                        Have a question about your sell request?
                    </p>

                    <a href="{{ route('contact.us') }}">
                        Contact Us
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>


        </div>

    </div>

</div>

@endsection