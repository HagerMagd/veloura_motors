<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'User Dashboard')
    </title>

    {{-- Bootstrap --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Bootstrap Icons --}}
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    {{-- User Dashboard CSS --}}
    <link
        rel="stylesheet"
        href="{{ asset('assets/userdashboard/css.css') }}"
    >

    @stack('css')

</head>

<body>

    {{-- SIDEBAR --}}
    @include('layouts.user-dashboard.side-bar')


    {{-- MAIN CONTENT --}}
    <main class="user-main-content">

        @yield('body')

    </main>


    {{-- Bootstrap JS --}}
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('js')

</body>

</html>