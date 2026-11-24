@extends('layouts.layouts_frontend.app')

@section('body')

<div class="register-page">

    <div class="register-card">

        {{-- =========================
             HEADER
        ========================== --}}

        <div class="register-header">

            <div class="register-icon">
                <i class="bi bi-person-plus"></i>
            </div>

            <h2>Create Your Account</h2>

            <p>
                Join us and start exploring your dream cars
            </p>

        </div>


        {{-- =========================
             FORM
        ========================== --}}

        <form
            method="POST"
            action="{{ route('register') }}"
            enctype="multipart/form-data"
        >

            @csrf


            {{-- NAME --}}

            <div class="register-field">

                <label for="name">
                    Full Name
                </label>

                <div class="input-wrapper">

                    <i class="bi bi-person"></i>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                        autofocus
                        autocomplete="name"
                    >

                </div>

                <x-input-error
                    :messages="$errors->get('name')"
                    class="register-error"
                />

            </div>


            {{-- PHONE --}}

            <div class="register-field">

                <label for="phone">
                    Phone Number
                </label>

                <div class="input-wrapper">

                    <i class="bi bi-telephone"></i>

                    <input
                        id="phone"
                        type="tel"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Enter your phone number"
                        required
                        autocomplete="tel"
                    >

                </div>

                <x-input-error
                    :messages="$errors->get('phone')"
                    class="register-error"
                />

            </div>


            {{-- ADDRESS --}}

            <div class="register-field">

                <label for="address">
                    Address
                </label>

                <div class="input-wrapper">

                    <i class="bi bi-geo-alt"></i>

                    <input
                        id="address"
                        type="text"
                        name="address"
                        value="{{ old('address') }}"
                        placeholder="Enter your address"
                        required
                        autocomplete="street-address"
                    >

                </div>

                <x-input-error
                    :messages="$errors->get('address')"
                    class="register-error"
                />

            </div>


            {{-- EMAIL --}}

            <div class="register-field">

                <label for="email">
                    Email Address
                </label>

                <div class="input-wrapper">

                    <i class="bi bi-envelope"></i>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        autocomplete="username"
                    >

                </div>

                <x-input-error
                    :messages="$errors->get('email')"
                    class="register-error"
                />

            </div>


            {{-- PASSWORD --}}

            <div class="register-field">

                <label for="password">
                    Password
                </label>

                <div class="input-wrapper">

                    <i class="bi bi-lock"></i>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Create a password"
                        required
                        autocomplete="new-password"
                    >

                </div>

                <x-input-error
                    :messages="$errors->get('password')"
                    class="register-error"
                />

            </div>


            {{-- CONFIRM PASSWORD --}}

            <div class="register-field">

                <label for="password_confirmation">
                    Confirm Password
                </label>

                <div class="input-wrapper">

                    <i class="bi bi-lock-fill"></i>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        required
                        autocomplete="new-password"
                    >

                </div>

                <x-input-error
                    :messages="$errors->get('password_confirmation')"
                    class="register-error"
                />

            </div>


            {{-- PROFILE IMAGE --}}

            <div class="register-field">

                <label for="image">
                    Profile Image
                </label>

                <div class="profile-upload">

                    <div class="profile-preview">

                        <i class="bi bi-person"></i>

                    </div>

                    <div class="profile-upload-content">

                        <label
                            for="image"
                            class="upload-btn"
                        >
                            <i class="bi bi-camera me-1"></i>
                            Choose Photo
                        </label>

                        <input
                            id="image"
                            type="file"
                            name="image"
                            accept="image/*"
                        >

                        <small>
                            JPG, PNG or JPEG
                        </small>

                    </div>

                </div>

                <x-input-error
                    :messages="$errors->get('image')"
                    class="register-error"
                />

            </div>


            {{-- BUTTON --}}

            <button
                type="submit"
                class="register-submit"
            >

                Create Account

                <i class="bi bi-arrow-right"></i>

            </button>


            {{-- LOGIN --}}

            <div class="register-login">

                <span>
                    Already have an account?
                </span>

                <a href="{{ route('login') }}">
                    Login
                </a>

            </div>

        </form>

    </div>

</div>

@endsection