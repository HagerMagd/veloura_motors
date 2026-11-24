@extends('layouts.layouts_frontend.app')

@section('body')

<div class="auth-page">

    <div class="auth-container">

        {{-- LEFT SIDE --}}
        <div class="auth-image">

            <div class="auth-overlay">

                <span class="auth-small-title">
                    WELCOME BACK
                </span>

                <h1>
                    Find Your<br>
                    Perfect Car
                </h1>

                <p>
                    Discover premium vehicles and enjoy
                    a seamless car buying experience.
                </p>

            </div>

        </div>


        {{-- RIGHT SIDE --}}
        <div class="auth-form-wrapper">

            <div class="auth-form">

                <div class="auth-header">

                    <span class="auth-label">
                        CAR SHOWROOM
                    </span>

                    <h2>
                        Welcome Back
                    </h2>

                    <p>
                        Login to your account to continue
                    </p>

                </div>


                {{-- SESSION STATUS --}}

                <x-auth-session-status
                    class="auth-session-status"
                    :status="session('status')"
                />


                {{-- REGISTER LINK --}}

                <div class="auth-register">

                    <span>
                        Don't have an account?
                    </span>

                    <a href="{{ route('register') }}">
                        Create Account
                    </a>

                </div>


                {{-- LOGIN FORM --}}

                <form
                    method="POST"
                    action="{{ route('login') }}"
                >

                    @csrf


                    {{-- EMAIL --}}

                    <div class="auth-field">

                        <label for="email">
                            Email Address
                        </label>

                        <div class="auth-input">

                            <i class="bi bi-envelope"></i>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Enter your email"
                                required
                                autofocus
                                autocomplete="username"
                            >

                        </div>

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="auth-error"
                        />

                    </div>


                    {{-- PASSWORD --}}

                    <div class="auth-field">

                        <label for="password">
                            Password
                        </label>

                        <div class="auth-input">

                            <i class="bi bi-lock"></i>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                            >

                        </div>

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="auth-error"
                        />

                    </div>


                    {{-- OPTIONS --}}

                    <div class="auth-options">

                        <label class="remember-me">

                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                            >

                            <span>
                                Remember me
                            </span>

                        </label>


                        @if (Route::has('password.request'))

                            <a
                                href="{{ route('password.request') }}"
                                class="forgot-password"
                            >
                                Forgot password?
                            </a>

                        @endif

                    </div>


                    {{-- BUTTON --}}

                    <button
                        type="submit"
                        class="auth-submit"
                    >

                        <span>
                            Login to Account
                        </span>

                        <i class="bi bi-arrow-right"></i>

                    </button>

                </form>


                {{-- FOOTER --}}

                <div class="auth-footer">

                    <span>
                        © {{ date('Y') }} Veloura Motors
                    </span>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection