
@extends('layouts.layout-admin-dashboard.app')

@section('title', 'Notifications')

@section('body')

<div class="notifications-page">

    <div class="notifications-heading">
        <div>
            <span class="page-subtitle">SHOWROOM ACTIVITY</span>
            <h2>Notifications</h2>
            <p>Keep track of everything happening in your showroom.</p>
        </div>

        <div class="heading-icon">
            <i class="bi bi-bell"></i>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="notification-stat-card">
                <div>
                    <span>Total Notifications</span>
                    <h3>{{ $totalNotifications }}</h3>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-bell"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="notification-stat-card">
                <div>
                    <span>Unread Notifications</span>
                    <h3>{{ $unreadCount }}</h3>
                </div>
                <div class="stat-icon unread-icon">
                    <i class="bi bi-envelope"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Notifications List -->
    <div class="notifications-container">

        <div class="notifications-list-header">
            <div>
                <h5>Recent Activity</h5>
                <p>All your showroom notifications</p>
            </div>

            <span class="notifications-total">
                {{ $totalNotifications }} Notifications
            </span>
        </div>

        <div class="notifications-list">

            @forelse($notifications as $notification)

                <a href="{{ $notification->data['url'] ?? '#' }}"
                   class="notification-card notification-item
                   {{ $notification->read_at ? 'is-read' : 'unread' }}"
                   data-id="{{ $notification->id }}"
                   data-read-url="{{ route('dashboard.notifiaction.read', $notification->id) }}">

                    <div class="notification-card-icon">
                        <i class="bi bi-bell"></i>
                    </div>

                    <div class="notification-card-content">

                        <div class="notification-card-top">

                            <h6>
                                {{ $notification->data['title'] ?? 'New Notification' }}
                            </h6>

                            <span class="notification-time">
                                {{ $notification->created_at->diffForHumans() }}
                            </span>

                        </div>

                        <p>
                            {{ $notification->data['body'] ?? '' }}
                        </p>

                    </div>

                    @if(!$notification->read_at)
                        <span class="unread-indicator"></span>
                    @endif

                </a>

            @empty

                <div class="empty-notifications">
                    <i class="bi bi-bell-slash"></i>
                    <h5>No Notifications Yet</h5>
                    <p>You're all caught up. New updates will appear here.</p>
                </div>

            @endforelse

        </div>

        @if($notifications->hasPages())
            <div class="notifications-pagination">
                {{ $notifications->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
