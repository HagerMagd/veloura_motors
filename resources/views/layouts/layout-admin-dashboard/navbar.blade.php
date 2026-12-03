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


<div class="nav-icon notification-wrapper">

    <button type="button"
            class="notification-toggle"
            id="notificationToggle"
            aria-label="Notifications">
        <i class="bi bi-bell"></i>
    </button>

    @if($unreadNotificationsCount > 0)
        <span class="badge-count" id="unreadNotificationsCount">
            {{ $unreadNotificationsCount }}
        </span>
    @endif

    @include('layouts.layout-admin-dashboard.notifications')

</div>


        
<!-- Message -->


<div class="nav-icon message-wrapper">

    <button type="button" class="message-toggle" id="messageToggle">
        <i class="bi bi-envelope envelope-closed"></i>
        <i class="bi bi-envelope-open envelope-open"></i>
    </button>

    <span class="badge-count" id="unreadMessagesCount">
        {{ \App\Models\Contact::where('is_read', false)->count() }}
    </span>

    @include('layouts.layout-admin-dashboard.messages')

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

@push('js')

<script>
    const messageToggle = document.getElementById('messageToggle');
const messagesDropdown = document.getElementById('messagesDropdown');

messageToggle.addEventListener('click', function () {

    messagesDropdown.style.display =
        messagesDropdown.style.display === 'block'
            ? 'none'
            : 'block';

});


document.addEventListener('DOMContentLoaded', function () {

    const notificationToggle = document.getElementById('notificationToggle');
    const notificationsDropdown = document.getElementById('notificationsDropdown');

    if (notificationToggle && notificationsDropdown) {

        notificationToggle.addEventListener('click', function () {

            notificationsDropdown.style.display =
                notificationsDropdown.style.display === 'block'
                    ? 'none'
                    : 'block';

        });

    }

});
</script>

    
@endpush