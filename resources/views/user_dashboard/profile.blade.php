@extends('layouts.user-dashboard.app')

@section('title', 'My Profile')

@section('body')
@include('user_dashboard.success')
@php
    $user = auth()->user();
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
@endphp

<div class="profile-page">
    <div class="profile-heading">
        <div>
            <span class="profile-eyebrow">MY ACCOUNT</span>
            <h2>My Profile</h2>
            <p>Manage your personal information and account details.</p>
        </div>

        <div class="profile-breadcrumb">
            <span>Home</span>
            <i class="bi bi-chevron-right"></i>
            <strong>My Profile</strong>
        </div>
    </div>

    <div class="profile-layout">

        {{-- Profile Card --}}
        <div class="profile-main-card">

            <div class="profile-cover">
                <div class="cover-pattern"></div>
                <span class="cover-label">
                    <i class="bi bi-shield-check"></i>
                    PERSONAL ACCOUNT
                </span>
            </div>

            <div class="profile-user">
                <div class="profile-avatar">
                    {{ $initials ?: 'U' }}
                </div>

                <div class="profile-user-info">
                    <h3>{{ $user->name }}</h3>
                    <p>{{ $user->email }}</p>
                    <span class="account-status">
                        <span></span>
                      @if ($user->status ==1)
                         Active Account
                      @else
                          DisActive Account
                      @endif 
                    </span>
                </div>

                <button type="button"
                        class="edit-profile-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#editProfileModal">
                    <i class="bi bi-pencil-square"></i>
                    Edit Profile
                </button>
            </div>

            <div class="profile-divider"></div>

            <div class="profile-information">
                <div class="section-heading">
                    <div>
                        <span>ACCOUNT INFORMATION</span>
                        <h4>Personal Details</h4>
                    </div>
                    <i class="bi bi-person-vcard"></i>
                </div>

                <div class="information-grid">

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <span>Full Name</span>
                            <strong>{{ $user->name }}</strong>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div>
                            <span>Email Address</span>
                            <strong>{{ $user->email }}</strong>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-calendar3"></i>
                        </div>
                        <div>
                            <span>Member Since</span>
                            <strong>{{ $user->created_at?->format('d M Y') ?? 'N/A' }}</strong>
                        </div>
                    </div>

                    {{-- <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-patch-check"></i>
                        </div>
                       <div>
    <span>Account Created</span>
    <strong>{{ $user->created_at?->format('d M Y') ?? 'N/A' }}</strong>
</div>
                    </div> --}}

                </div>
            </div>
        </div>

        {{-- Side Information --}}
        <div class="profile-side-card">
            <div class="side-card-icon">
                <i class="bi bi-car-front-fill"></i>
            </div>

            <span class="side-eyebrow">WELCOME TO VELOURA</span>
            <h4>Your journey starts here.</h4>
            <p>
                Explore our collection, discover your dream car,
                and keep track of your booking requests.
            </p>

            <div class="side-card-line"></div>

            <div class="side-feature">
                <i class="bi bi-check-circle-fill"></i>
                <span>Personal account</span>
            </div>

            <div class="side-feature">
                <i class="bi bi-check-circle-fill"></i>
                <span>Easy booking experience</span>
            </div>

            <div class="side-feature">
                <i class="bi bi-check-circle-fill"></i>
                <span>Exclusive car collection</span>
            </div>
        </div>

    </div>
</div>


{{-- EDIT PROFILE MODAL --}}
<div class="modal fade" id="editProfileModal" tabindex="-1"
     aria-labelledby="editProfileModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content profile-modal">

            <div class="modal-header">
                <div>
                    <span class="modal-eyebrow">ACCOUNT SETTINGS</span>
                    <h5 class="modal-title" id="editProfileModalLabel">
                        Edit Your Profile
                    </h5>
                </div>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('profile.update',$user->id) }}">
                @csrf
                @method('PATCH')

                <div class="modal-body">

                    <p class="modal-description">
                        Update your personal information below.
                    </p>

                    <div class="mb-3">
                        <label for="name" class="profile-form-label">
                            Full Name
                        </label>

                        <div class="profile-input-wrapper">
                            <i class="bi bi-person"></i>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   required
                                   autocomplete="name">
                        </div>

                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="profile-form-label">
                            Email Address
                        </label>

                        <div class="profile-input-wrapper">
                            <i class="bi bi-envelope"></i>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required
                                   autocomplete="email">
                        </div>

                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="cancel-btn"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="save-profile-btn">
                        <i class="bi bi-check2"></i>
                        Save Changes
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection


