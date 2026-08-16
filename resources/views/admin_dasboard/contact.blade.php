@extends('layouts.layout-admin-dashboard.app')

@section('body')

<div class="container-fluid contacts-page">

    {{-- ================================
         Page Header
    ================================= --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="mb-1">
                Contact Messages
            </h2>

            <p class="text-muted mb-0">
                Manage messages received from website visitors
            </p>
        </div>

    </div>


    {{-- ================================
         Messages Box
    ================================= --}}

    <div class="dashboard-box">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="mb-1">
                    <i class="bi bi-envelope me-2"></i>
                    Contact Messages
                </h4>

                <small class="text-muted">
                    Messages submitted through the contact form
                </small>
            </div>

            <span class="badge bg-dark">
                {{ $contacts->total() }} Messages
            </span>

        </div>


        {{-- ================================
             Messages Table
        ================================= --}}

        <div class="table-responsive contacts-table-wrapper">

            <table class="table contacts-table align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Subject</th>

                        <th>Message</th>

                        <th>Date</th>

                        <th class="text-center">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($contacts as $contact)

                        <tr>

                            {{-- Number --}}
                            <td>
                                {{ $contacts->firstItem() + $loop->index }}
                            </td>


                            {{-- Name --}}
                            <td>

                                <div class="contact-user">

                                    <div class="contact-avatar">

                                        {{ strtoupper(substr($contact->name, 0, 1)) }}

                                    </div>

                                    <strong>
                                        {{ $contact->name }}
                                    </strong>

                                </div>

                            </td>


                            {{-- Email --}}
                            <td>

                                {{ $contact->email }}

                            </td>


                            {{-- Subject --}}
                            <td>

                                <span class="subject-text">

                                    {{ $contact->subject }}

                                </span>

                            </td>


                            {{-- Message --}}
                            <td>

                                <span class="message-preview">

                                    {{ $contact->message }}

                                </span>

                            </td>


                            {{-- Date --}}
                            <td>

                                <span class="text-muted">

                                    {{ $contact->created_at->format('M d, Y') }}

                                </span>

                            </td>


                            {{-- Action --}}
                            <td class="text-center">

                                <button
                                    type="button"
                                    class="btn btn-sm btn-dashboard view-message-btn"

                                    data-bs-toggle="modal"
                                    data-bs-target="#messageModal"

                                    data-name="{{ $contact->name }}"
                                    data-email="{{ $contact->email }}"
                                    data-subject="{{ $contact->subject }}"
                                    data-message="{{ $contact->message }}"
                                    data-date="{{ $contact->created_at->format('M d, Y') }}"
                                >

                                    <i class="bi bi-eye"></i>

                                    View

                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="text-center py-5"
                            >

                                <i class="bi bi-envelope-x fs-1 text-muted"></i>

                                <h5 class="mt-3">
                                    No Messages Found
                                </h5>

                                <p class="text-muted mb-0">
                                    There are no contact messages yet.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- ================================
             Pagination
        ================================= --}}

        @if($contacts->hasPages())

            <div class="mt-4">

                {{ $contacts->links() }}

            </div>

        @endif


    </div>

</div>



{{-- =================================================
     Message Details Modal
================================================= --}}

<div
    class="modal fade contact-modal"
    id="messageModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">


            {{-- Header --}}

            <div class="modal-header">

                <div>

                    <h5 class="modal-title">

                        <i class="bi bi-envelope-open me-2"></i>

                        Message Details

                    </h5>

                    <small
                        id="message_date"
                        class="text-muted"
                    ></small>

                </div>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>


            {{-- Body --}}

            <div class="modal-body">


                {{-- Sender --}}

                <div class="contact-detail mb-4">

                    <div class="contact-detail-icon">

                        <i class="bi bi-person"></i>

                    </div>

                    <div>

                        <small class="text-muted">
                            Sender
                        </small>

                        <h6
                            id="message_name"
                            class="mb-0"
                        ></h6>

                    </div>

                </div>


                {{-- Email --}}

                <div class="contact-detail mb-4">

                    <div class="contact-detail-icon">

                        <i class="bi bi-envelope"></i>

                    </div>

                    <div>

                        <small class="text-muted">
                            Email
                        </small>

                        <h6
                            id="message_email"
                            class="mb-0"
                        ></h6>

                    </div>

                </div>


                {{-- Subject --}}

                <div class="contact-detail mb-4">

                    <div class="contact-detail-icon">

                        <i class="bi bi-chat-left-text"></i>

                    </div>

                    <div>

                        <small class="text-muted">
                            Subject
                        </small>

                        <h6
                            id="message_subject"
                            class="mb-0"
                        ></h6>

                    </div>

                </div>


                {{-- Message --}}

                <div class="message-content-box">

                    <div class="d-flex align-items-center mb-3">

                        <i class="bi bi-chat-square-text me-2"></i>

                        <strong>
                            Message
                        </strong>

                    </div>

                    <p
                        id="message_content"
                        class="mb-0"
                    ></p>

                </div>


            </div>


            {{-- Footer --}}

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >

                    Close

                </button>

            </div>

        </div>

    </div>

</div>

@endsection



@push('js')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const buttons =
        document.querySelectorAll('.view-message-btn');


    buttons.forEach(function (button) {

        button.addEventListener('click', function () {

            /*
            |--------------------------------------------------------------------------
            | Get Data
            |--------------------------------------------------------------------------
            */

            const name =
                this.dataset.name;

            const email =
                this.dataset.email;

            const subject =
                this.dataset.subject;

            const message =
                this.dataset.message;

            const date =
                this.dataset.date;


            /*
            |--------------------------------------------------------------------------
            | Fill Modal
            |--------------------------------------------------------------------------
            */

            document.getElementById('message_name').textContent =
                name;

            document.getElementById('message_email').textContent =
                email;

            document.getElementById('message_subject').textContent =
                subject;

            document.getElementById('message_content').textContent =
                message;

            document.getElementById('message_date').textContent =
                date;

        });

    });

});

</script>

@endpush