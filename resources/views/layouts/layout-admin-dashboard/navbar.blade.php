<nav class="top-navbar">

    <div class="left-section">

        <button class="toggle-btn" id="toggleSidebar">
            <i class="bi bi-list"></i>
        </button>

        <h4 class="page-title">
            @yield('page-title', 'Dashboard')
        </h4>

    </div>

    <div class="right-section">

        <!-- Search -->

        <div class="search-box">

            <i class="bi bi-search"></i>

            <input type="text" placeholder="Search...">

        </div>

        <!-- Notification -->

        <div class="nav-icon">

            <i class="bi bi-bell-fill"></i>

            <span class="badge-count">3</span>

        </div>

        <!-- Message -->

        <div class="nav-icon">

            <i class="bi bi-envelope-fill"></i>

            <span class="badge-count">5</span>

        </div>

        <!-- Profile -->

        <div class="profile-area dropdown">

            <a class="profile-btn dropdown-toggle"
               href="#"
               role="button"
               data-bs-toggle="dropdown">

                <img src="https://i.pravatar.cc/100?img=12">

                <div>

                    <h6>Admin</h6>

                    <small>Administrator</small>

                </div>

            </a>

            <ul class="dropdown-menu dropdown-menu-end">

                <li>
                    <a class="dropdown-item" href="#">
                        <i class="bi bi-person"></i>
                        Profile
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="#">
                        <i class="bi bi-gear"></i>
                        Settings
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <a class="dropdown-item text-danger" href="#">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>