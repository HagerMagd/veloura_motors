@extends('layouts.layouts_frontend.app')
@section('title')
    Veloura Motors
@endsection

@section('body')
    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 animate-fade-left">
                    <h1 class="hero-title">{{ $hero_section->title }}</h1>
                    <p class="hero-subtitle">{{ $hero_section->subtitle }}.</p>
                    <div class="hero-buttons">
                        <a href="#cars" class="btn btn-primary-custom">
                            <i class="bi bi-search me-2"></i>

                            {{ $hero_section->btn1_text }}
                        </a>
                        <a href="#sell" class="btn btn-outline-custom">
                            <i class="bi bi-car-front me-2"></i>{{ $hero_section->btn2_text }}
                        </a>
                        <a href="#contact" class="btn btn-outline-custom">
                            <i class="bi bi-telephone me-2"></i> {{ $hero_section->btn3_text }}
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 animate-fade-right">
                    <div class="hero-image">
                        <img src="{{ asset(asset('uploads/'.$hero_section->image)) }}" alt="Luxury Sports Car">
                        <div class="hero-badge">
                            <h4><span class="counter" data-target="{{ $car_count }}">0</span>+</h4>
                            <p>Premium Vehicles</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="about">
        <div class="container">
            <h2 class="section-title">Why Choose LuxeDrive</h2>
            <p class="section-subtitle">Experience automotive excellence with our premium services and handpicked
                selection of luxury vehicles.</p>
            <div class="row g-4">

                @foreach ($features as $feature)
                    <div class="col-md-4 animate-fade-up delay-1">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="{{ $feature->icon }}"></i>
                            </div>
                            <h4>{{ $feature->title }}</h4>
                            <p>{{ $feature->description }}</p>
                        </div>
                    </div>
                @endforeach


            </div>
        </div>
        </div>
    </section>

    <!-- Latest Cars -->

    <section class="cars-section">
        <div class="container">
            <h2 class="section-title">Latest Arrivals</h2>
            <p class="section-subtitle">Freshly added premium vehicles waiting for their next owner.</p>
            <div class="row g-4">
                @foreach ($latest_cars as $car)
                    <div class="col-md-6 col-lg-3">
                        <div class="car-card">
                            <div class="car-image">
                            @if($car->carimages->count() > 0)

    <img src="{{ asset('uploads/' . $car->carimages->first()->path) }}"
         alt="{{ $car->name }}">

@else

    <img src="{{ asset('assets/images/sell-car.jpg') }}"
         alt="{{ $car->name }}">

@endif   
                                <span class="car-badge">Latest</span>
                            </div>
                            <div class="car-content">
                                <h4>{{ $car->name }}</h4>
                                <div class="car-price">{{ $car->price }}</div>
                                <div class="car-specs">
                                    <span class="car-spec"><i class="bi bi-fuel-pump"></i>
                                        {{ ucfirst($car->fuel_type) }}</span>
                                    <span class="car-spec"><i class="bi bi-speedometer"></i> {{ $car->mileage }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>


        </div>
    </section>

    <!-- Why Choose Us -->

    <section class="why-section">
        <div class="container">
            <h2 class="section-title">The LuxeDrive Advantage</h2>
            <p class="section-subtitle">Discover why thousands of customers trust us for their luxury car purchases.</p>
            <div class="row g-4">
                @foreach ($advantages as $advantage)
                    <div class="col-md-6 col-lg-4">
                        <div class="why-card">
                            <div class="why-icon"><i class="{{ $advantage->icon }}"></i></div>
                            <div>
                                <h5>{{ $advantage->title }}</h5>
                                <p>{{ $advantage->description }} .</p>
                            </div>
                        </div>
                    </div>
                @endforeach



            </div>
        </div>
        </div>
    </section>


    <!-- Statistics / Numbers -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-3">
                    <div class="stat-box">
                        <h2><span class="counter" data-target="{{ $car_count }}">0</span>+</h2>
                        <p>Cars Sold</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box">
                        <h2><span class="counter" data-target="{{ $brand_count }}">0</span>+</h2>

                        <p>Luxury Brands</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box">
                        <h2><span class="counter" data-target="{{ $user_count }}">0</span>+</h2>
                        <p>Happy Clients</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box">
                        <h2>24/7</h2>
                        <p>Customer Support</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cars Listing -->
    <section class="cars-section" id="cars">
        <div class="container">
            <h2 class="section-title">Featured Vehicles</h2>
            <p class="section-subtitle">Explore our handpicked selection of premium automobiles ready for you.</p>
            <div class="row g-4">

                @foreach ($featured_cars as $featured)
                    <div class="col-md-6 col-lg-4">

                        <div class="car-card">

                            <div class="car-image">

                                @if($featured->carimages->count() > 0)

    <img src="{{ asset('uploads/'.$featured->carimages->first()->path) }}"
         alt="{{ $featured->name }}">

@else

    <img src="{{ asset('assets/images/sell-car.jpg') }}"
         alt="{{ $featured->name }}">

@endif

                                <span class="car-badge">Featured</span>

                            </div>

                            <div class="car-content">

                                <h4>{{ $featured->name }}</h4>

                                <div class="car-price">
                                    ${{ number_format($featured->price) }}
                                </div>

                                <div class="car-specs">

                                    <span class="car-spec">
                                        <i class="bi bi-fuel-pump"></i>
                                        {{ ucfirst($featured->fuel_type) }}
                                    </span>

                                    <span class="car-spec">
                                        <i class="bi bi-speedometer"></i>
                                        {{ $featured->mileage }} km/h
                                    </span>

                                    <span class="car-spec">
                                        <i class="bi bi-gear"></i>
                                        {{ ucfirst($featured->transmission) }}
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>
                @endforeach

            </div>


            <div class="text-center mt-5">
                <a href="{{ route('cars.index') }}" class="btn btn-primary-custom btn-lg">
                    View All Cars <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials-section">
        <div class="container">
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-subtitle">Real experiences from our valued customers who found their dream cars with us.
            </p>
            <div class="row g-4">

                @foreach ($testimonials as $testimonial)
                    <div class="col-md-4">
                        <div class="testimonial-card">
                            <div class="testimonial-stars">

                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $testimonial->rating)
                                        <i class="bi bi-star-fill"></i>
                                    @else
                                        <i class="bi bi-star"></i>
                                    @endif
                                @endfor

                            </div>
                            <p class="testimonial-text">{{ $testimonial->comment }}</p>
                            <div class="testimonial-author">
                                <img src="{{ asset('uploads/'.$testimonial->image) }}" alt="James Wilson">
                                <div>
                                    <h5>{{ $testimonial->name }}</h5>
                                    <p>{{ $testimonial->job_title }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach


            </div>
        </div>
    </section>

    <!-- Sell Your Car -->
    <section class="sell-section" id="sell">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 animate-fade-left">
                    <div class="sell-image">
                        <img src="{{ asset('uploads/'.'assets/images/sell-car.jpg') }}" alt="Sell Your Car">
                    </div>
                </div>
                <div class="col-lg-6 animate-fade-right">
                    <div class="sell-content">
                        <h2>Want to Sell Your Car?</h2>
                        <p>Get the best value for your vehicle with our hassle-free selling process. We offer fair
                            market prices and instant payments.</p>
                        <ul class="sell-benefits">
                            <li><i class="bi bi-check"></i> Free vehicle valuation within 24 hours</li>
                            <li><i class="bi bi-check"></i> Instant payment upon agreement</li>
                            <li><i class="bi bi-check"></i> We handle all paperwork</li>
                            <li><i class="bi bi-check"></i> Free pickup from your location</li>
                        </ul>
                        <a href="{{route('sellform')}}" class="btn btn-primary-custom btn-lg">
                            join us now<i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brands -->
 <section class="brands-section">
    <div class="container">

        <div class="brands-heading">
            <span class="brands-eyebrow">DISCOVER EXCELLENCE</span>

            <h2 class="section-title">Our Premium Brands</h2>

            <span class="brands-title-line"></span>

            <p>Exceptional brands. Extraordinary journeys.</p>
        </div>

        <div class="brands-track">

            @foreach ($brands as $brand)
                <a href="{{ route('show.brand',$brand->id)}}"
                   class="brand-card"
                   aria-label="Explore {{ $brand->name }} cars">

                    <div class="brand-logo-circle">

                        <img
                            src="{{ asset('uploads/' . $brand->logo_path) }}"
                            alt="{{ $brand->name }}"
                            class="brand-logo"
                            loading="lazy"
                        >

                    </div>

                    <h3 class="brand-name">{{ $brand->name }}</h3>

                    <span class="brand-explore">
                        EXPLORE
                        <i class="bi bi-arrow-up-right"></i>
                    </span>

                </a>
            @endforeach

        </div>

    </div>
</section>

    <section class="sell-section">
        <div class="container text-center">
            <h2 class="section-title">Ready To Drive Your Dream Car?</h2>
            <p class="section-subtitle">Explore our full luxury collection and book your next ride today.</p>
            <a href="{{ route('featuredCars') }}" class="btn btn-primary-custom btn-lg">
                Browse All Vehicles
            </a>
        </div>
    </section>
    <!-- Call To Action -->
@endsection

@push('js')
    <script>
        const counters = document.querySelectorAll('.counter');

        const observer = new IntersectionObserver(entries => {

            entries.forEach(entry => {

                if (entry.isIntersecting) {

                    const counter = entry.target;

                    const target = +counter.dataset.target;

                    let current = 0;

                    const increment = target / 100;

                    const updateCounter = () => {

                        current += increment;

                        if (current < target) {

                            counter.innerText = Math.ceil(current);

                            requestAnimationFrame(updateCounter);

                        } else {

                            counter.innerText = target;

                        }
                    };

                    updateCounter();

                    observer.unobserve(counter);
                }

            });

        }, {
            threshold: 0.5
        });

        counters.forEach(counter => {
            observer.observe(counter);
        });
    </script>
@endpush
