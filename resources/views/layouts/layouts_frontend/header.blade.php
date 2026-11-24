<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container">

        {{-- Logo --}}
        <a class="navbar-brand" href="{{ route('home') }}">
            Veloura <span>Motors</span>
        </a>

        {{-- Mobile Button --}}
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>


        <div class="collapse navbar-collapse" id="navbarNav">

            {{-- Main Menu --}}
            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown">

                        Cars
                    </a>

                    <ul class="dropdown-menu">

                        <li>
                            <a class="dropdown-item" href="{{ route('cars.index') }}">
                                All Cars
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('featuredCars') }}">
                                Featured Cars
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('latestcar') }}">
                                Latest Cars
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="#">
                                Luxury Cars
                            </a>
                        </li>

                    </ul>
                </li>


                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown">

                        Brands
                    </a>

                    <ul class="dropdown-menu">

                        @foreach ($all_brands as $brand)

                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('show.brand', $brand->id) }}">

                                    {{ $brand->name }}

                                </a>
                            </li>

                        @endforeach

                    </ul>

                </li>


                <li class="nav-item">
                    <a class="nav-link" href="{{ route('sellform') }}">
                        Sell Your Car
                    </a>
                </li>


                <li class="nav-item">
                    <a class="nav-link" href="{{ route('testimonial') }}">
                        Reviews
                    </a>
                </li>


                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact.us') }}">
                        Contact
                    </a>
                </li>

            </ul>


            {{-- Right Side --}}
            <div class="navbar-actions">

                <a href="{{ route('cars.index') }}"
                   class="btn btn-primary-custom">

                    Explore Cars

                </a>


                @auth

                    <a href="{{ route('dashboard.user.home') }}"
                       class="nav-user-link">

                        <i class="bi bi-person-circle"></i>

                        {{ auth()->user()->name }}

                    </a>


                    <form method="POST"
                          action="{{ route('logout') }}"
                          class="m-0">

                        @csrf

                        <button type="submit"
                                class="nav-logout-btn"
                                title="Logout">

                            <i class="bi bi-box-arrow-right"></i>

                        </button>

                    </form>

                @else

                    <a href="{{ route('login') }}"
                       class="btn btn-outline-custom">

                        Login

                    </a>

                    <a href="{{ route('register') }}"
                       class="btn btn-primary-custom">

                        Create Account

                    </a>

                @endauth

            </div>

        </div>
    </div>
</nav>