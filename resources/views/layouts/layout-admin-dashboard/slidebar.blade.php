<div class="sidebar" id="sidebar">

    <div class="logo">

        <a href="#" class="logo-text">

            Veloura <span>Motors</span>

        </a>

    </div>

    <ul class="sidebar-menu">

        <!-- Dashboard -->

        <li>

            <a href="{{route('dashboard.home')}}" class="active">

                <i class="bi bi-grid-fill"></i>

                <span>Dashboard</span>

            </a>

        </li>

        <!-- Cars -->

        <li class="menu-item">

            <div class="menu-link">

                <div>

                    <i class="bi bi-car-front-fill"></i>

                    <span>Cars</span>

                </div>

                <i class="bi bi-chevron-down arrow"></i>

            </div>

            <ul class="submenu">

                <li><a href="{{route('dashboard.cars.index')}}">All Cars</a></li>

                <li><a href="{{route('dashboard.cars.create')}}">Add Car</a></li>

                <li><a href="#">Featured Cars</a></li>

                <li><a href="#">Latest Cars</a></li>

            </ul>

        </li>

        <!-- Brands -->

        <li class="menu-item">

            <div class="menu-link">

                <div>

                    <i class="bi bi-tags-fill"></i>

                    <span>Brands</span>

                </div>

                <i class="bi bi-chevron-down arrow"></i>

            </div>

            <ul class="submenu">

                <li><a href="{{route('dashboard.brand.index')}}">All Brands</a></li>

                <li><a href="{{ route('dashboard.brand.create') }}">Add Brand</a></li>

            </ul>

        </li>

        <!-- Testimonials -->

        <li class="menu-item">

            <div class="menu-link">

                <div>

                    <i class="bi bi-chat-square-quote-fill"></i>

                    <span>Testimonials</span>

                </div>

                <i class="bi bi-chevron-down arrow"></i>

            </div>

            <ul class="submenu">

                <li><a href="{{route('dashboard.testimonial.index')}}">All Testimonials</a></li>

                <li><a href="{{ route('dashboard.testimonial.create') }}">Add Testimonial</a></li>

            </ul>

        </li>

        <!-- Website -->

        <li class="menu-item">

            <div class="menu-link">

                <div>

                    <i class="bi bi-globe2"></i>

                    <span>Website Management</span>

                </div>

                <i class="bi bi-chevron-down arrow"></i>

            </div>

            <ul class="submenu">

                <li><a href="{{route('dashboard.hero-section.index')}}">Hero Section</a></li>

                <li><a href="{{route('dashboard.Features-section.index')}}">Features</a></li>

                <li><a href="{{route('dashboard.advantage-section.index')}}">Advantages</a></li>

            </ul>

        </li>

        <!-- Contact -->

        <li class="menu-item">

            <div class="menu-link">

                <div>

                    <i class="bi bi-envelope-fill"></i>

                    <span>Contact</span>

                </div>

                <i class="bi bi-chevron-down arrow"></i>

            </div>

            <ul class="submenu">

                <li><a href="{{route('dashboard.contact.index')}}">Messages</a></li>

            </ul>

        </li>

        <!-- Sell -->

        <li class="menu-item">

            <div class="menu-link">

                <div>

                    <i class="bi bi-car-front"></i>

                    <span>Sell Requests</span>

                </div>

                <i class="bi bi-chevron-down arrow"></i>

            </div>

            <ul class="submenu">

                <li><a href="{{route('dashboard.sell-requests.index')}}">All Requests</a></li>

            </ul>

        </li>

        <!-- Booking -->

        <li class="menu-item">

            <div class="menu-link">

                <div>

                    <i class="bi bi-calendar-check-fill"></i>

                    <span>Booking Requests</span>

                </div>

                <i class="bi bi-chevron-down arrow"></i>

            </div>

            <ul class="submenu">

                <li><a href="{{route('dashboard.booking-requests.index')}}">All Bookings</a></li>

            </ul>

        </li>

        <!-- Users -->

        <li class="menu-item">

            <div class="menu-link">

                <div>

                    <i class="bi bi-people-fill"></i>

                    <span>Users</span>

                </div>

                <i class="bi bi-chevron-down arrow"></i>

            </div>

            <ul class="submenu">

                <li><a href="{{route('dashboard.users.index')}}">All Users</a></li>

            </ul>

        </li>

        <hr>

        <li>

            <a href="#">

                <i class="bi bi-person-circle"></i>

                <span>Profile</span>

            </a>

        </li>

        <li>

            <a href="#">

                <i class="bi bi-box-arrow-right"></i>

                <span>Logout</span>

            </a>

        </li>

    </ul>

</div>