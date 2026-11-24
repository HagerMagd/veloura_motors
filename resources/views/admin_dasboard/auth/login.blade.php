
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Veloura Motors</title>
    <link rel="stylesheet" href="{{asset('assets/admindashbord/css.css')}}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

   
</head>

<body>

<div class="login-wrapper">

    <!-- Branding Section -->
    <div class="login-visual">

        <div class="brand">
            VELOURA <span>MOTORS</span>
        </div>

        <div class="visual-content">
            <h2>Welcome Back to Excellence.</h2>
            <p>
                Manage your showroom, oversee operations,
                and keep everything running smoothly.
            </p>
        </div>

        <div class="visual-footer">
            © {{ date('Y') }} Veloura Motors. All rights reserved.
        </div>

    </div>

    <!-- Login Form -->
    <div class="login-form-section">

        <div class="form-heading">
            <div class="subtitle">Administration Portal</div>
            <h1>Admin Login</h1>
            <p>Enter your credentials to access the dashboard.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success py-2 small">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{route('admin.login.submit')}}">
            @csrf

            <div class="mb-4">
                <label class="form-label">Email Address</label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fa-regular fa-envelope"></i>
                    </span>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="admin@example.com"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fa-solid fa-lock"></i>
                    </span>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password">

                    <button type="button" class="password-toggle" id="togglePassword">
                        <i class="fa-regular fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="login-btn">
                Sign In
                <i class="fa-solid fa-arrow-right ms-2"></i>
            </button>

        </form>

        <div class="security-note">
            <i class="fa-solid fa-shield-halved"></i>
            Secure Admin Access
        </div>

    </div>

</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {
        const isPassword = password.type === 'password';

        password.type = isPassword ? 'text' : 'password';

        eyeIcon.classList.toggle('fa-eye', !isPassword);
        eyeIcon.classList.toggle('fa-eye-slash', isPassword);
    });
</script>

</body>
</html>
