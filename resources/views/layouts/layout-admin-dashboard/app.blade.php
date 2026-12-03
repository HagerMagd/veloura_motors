<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title')</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/5.5.2/css/fileinput.min.css">
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/5.5.2/themes/explorer-fa5/theme.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Dashboard CSS -->

    <link rel="stylesheet" href="{{ asset('assets/admindashbord/css.css') }}">

</head>

<body>

    <div class="dashboard-wrapper">

        @include('layouts.layout-admin-dashboard.slidebar')

        <div class="main-content">

            @include('layouts.layout-admin-dashboard.navbar')

            <div class="content-wrapper">

                @yield('body')

            </div>

            @include('layouts.layout-admin-dashboard.footer')

        </div>

    </div>
   <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/5.5.2/js/fileinput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/5.5.2/themes/fa5/theme.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('assets/admindashbord/script.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

   
    
   @include('components.alert')

    @stack('js')

    @include('layouts.layout-admin-dashboard.message-modal')


<script>

document.addEventListener('DOMContentLoaded', function () {

    const messageItems = document.querySelectorAll('.message-item');

    messageItems.forEach(function (item) {

        item.addEventListener('click', function () {

            document.getElementById('modalCustomerName').textContent = this.dataset.name;
            document.getElementById('modalCustomerEmail').textContent = this.dataset.email;
            document.getElementById('modalMessageSubject').textContent = this.dataset.subject;
            document.getElementById('modalMessageBody').textContent = this.dataset.message;

            if (this.classList.contains('unread')) {

                fetch(this.dataset.readUrl, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {

                    if (data.success) {

                        this.classList.remove('unread');

                        const countElement = document.getElementById('unreadMessagesCount');

                        let count = Number(countElement.textContent);

                        countElement.textContent = count - 1;
                    }

                })
                .catch(error => console.error(error));

            }

        });

    });

});

</script>

</body>

</html>
