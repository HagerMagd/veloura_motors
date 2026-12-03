
<div class="messages-dropdown" id="messagesDropdown">

    <div class="messages-header">
        <div>
            <h6 class="mb-1">Messages</h6>
            <small class="text-muted">Recent customer messages</small>
        </div>

       <span id="unreadMessagesCount" class="badge-count">
    {{ \App\Models\Contact::where('is_read', false)->count() }}
</span>
    </div>

    <div class="messages-list"
    >
        @forelse ($messages as $message )
             
<div class="message-item unread"
     role="button"
     data-bs-toggle="modal"
     data-bs-target="#messageDetailsModal"
     data-id="{{ $message->id }}"
     data-read-url="{{ route('dashboard.contact.read', $message->id) }}"
     data-name="{{ $message->name }}"
     data-email="{{ $message->email }}"
     data-subject="{{ $message->subject }}"
     data-message="{{ $message->message }}">

    <div class="message-avatar">
        {{ strtoupper(substr($message->name, 0, 1)) }}
    </div>


            <div class="message-content">
                <div class="message-top">
                    <h6>{{$message->name}}</h6>
                    <small>{{$message->created_at->diffForHumans()}}</small>
                </div>

                <p class="message-subject">{{$message->subject}}</p>
                <p class="message-preview">
                   {{$message->message}}
                </p>
            </div>
        </div>
        @empty
            <h3>No message</h3>
        @endforelse
       
       

  
    </div>

    <div class="messages-footer">
        <a href="{{ route('dashboard.contact.index') }}">
            View All Messages
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>

</div>


