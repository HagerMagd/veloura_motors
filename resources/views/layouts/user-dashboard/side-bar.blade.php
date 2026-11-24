


    {{-- =====================================================
         SIDEBAR
    ====================================================== --}}

    <aside class="user-sidebar">


        {{-- LOGO --}}

        <div class="user-sidebar-logo">

            <div class="user-logo-icon">

                <i class="bi bi-car-front-fill"></i>

            </div>

            <div>

                <h4>
                    Veloura
                </h4>

                <span>
                    MOTORS
                </span>

            </div>

        </div>



        {{-- MENU --}}

        <nav class="user-sidebar-menu">


            <a
                href="{{route('dashboard.user.home')}}"
                class="user-sidebar-link  {{ request()->routeIs('dashboard.user.home') ? 'active' : '' }}"
            >

                <i class="bi bi-grid-1x2-fill"></i>

                <span>
                    Dashboard
                </span>

            </a>



            <a
                href="{{route('dashboard.user.booking')}}"
                    class="user-sidebar-link  {{ request()->routeIs('dashboard.user.booking') ? 'active' : '' }}"
            
            >

                <i class="bi bi-calendar-check"></i>

                <span>
                    My Bookings
                </span>

            </a>



            <a
                href="#"
                class="user-sidebar-link"
            >

                <i class="bi bi-heart"></i>

                <span>
                    Favorites
                </span>

            </a>



            <a
                href="{{route('dashboard.user.sell')}}"
                class="user-sidebar-link {{request()->routeIs('dashboard.user.sell')? 'active': ''}}"
            >

                <i class="bi bi-car-front"></i>

                <span>
                    My Sell Requests
                </span>

            </a>


        </nav>



        {{-- BOTTOM MENU --}}

        <div class="user-sidebar-bottom">


            <a
                href="{{route('profile.index')}}"
                class="user-sidebar-link"
            >

                <i class="bi bi-person"></i>

                <span>
                    My Profile
                </span>

            </a>



<form method="POST" action="{{ route('logout') }}" class="sidebar-logout-form">
    @csrf

    <button type="submit" class="sidebar-link">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </button>
</form>


        </div>


    </aside>

