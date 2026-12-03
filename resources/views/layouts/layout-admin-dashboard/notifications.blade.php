
<div class="messages-dropdown notifications-dropdown" id="notificationsDropdown">

    <div class="messages-header">
        <div>
            <h6 class="mb-1">Notifications</h6>
            <small class="text-muted">Recent system notifications</small>
        </div>


    </div>

    <div class="messages-list">

        @forelse ($notifications as $notification)

            <a href="{{ $notification->data['url'] ?? '#' }}"
               class="message-item unread notification-item"
               data-id="{{ $notification->id }}"
               data-read-url={{route('dashboard.notifiaction.read',$notification->id)}}
               >

               <div class="message-avatar">

    @if(!empty($notification->data['image']))
        <img
            src="{{ asset('storage/' . $notification->data['image']) }}"
            alt="Car Image"
            width="50"
            height="50"
            style="object-fit: cover; border-radius: 50%;">
    @else
        <i class="bi bi-bell"></i>
    @endif

</div>

                <div class="message-content">

                    <div class="message-top">
                        <h6>
                            {{ $notification->data['title'] ?? 'New Notification' }}
                        </h6>

                        <small>
                            {{ $notification->created_at->diffForHumans() }}
                        </small>
                    </div>

                    <p class="message-preview">
                        {{ $notification->data['body'] ?? '' }}
                    </p>

                </div>

            </a>

        @empty

            <div class="text-center p-3">
                <p class="text-muted mb-0">No notifications</p>
            </div>

        @endforelse

    </div>

    <div class="messages-footer">
        <a href="{{ route('dashboard.notifications.index') }}">
    View All Notifications
    <i class="bi bi-arrow-right"></i>
</a>
       

    </div>

</div>

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const notificationItems = document.querySelectorAll('.notification-item');

    notificationItems.forEach(function (item) {

        item.addEventListener('click', function (e) {

            e.preventDefault();

            const notificationUrl = this.href;

            if (!this.classList.contains('unread')) {
                window.location.href = notificationUrl;
                return;
            }

            
            const id = this.dataset.id;
            const readUrl = this.dataset.readUrl;


            fetch(readUrl, {
                method: 'PATCH',

                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })

            .then(function (response) {

                if (!response.ok) {
                    throw new Error('Failed to mark notification as read');
                }

                return response.json();
            })

            .then(function (data) {

                if (data.success) {
                   
                    window.location.href = notificationUrl;
                }

            })

            .catch(function (error) {
                console.error(error);
                alert('Something went wrong. Please try again.');
            });

        });

    });

});
</script>
@endpush
