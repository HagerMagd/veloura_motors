<!-- Message Details Modal -->
<div class="modal fade" id="messageDetailsModal" tabindex="-1"
     aria-labelledby="messageDetailsLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="messageDetailsLabel">
                    Message Details
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <div class="mb-3">
                    <label class="text-muted small">Customer Name</label>
                    <h6 id="modalCustomerName">Ahmed Ali</h6>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Email</label>
                    <p id="modalCustomerEmail">ahmed@example.com</p>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Subject</label>
                    <p id="modalMessageSubject">BMW X5 Inquiry</p>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Message</label>
                    <div class="message-full-content" id="modalMessageBody">
                        Message content will appear here.
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>

    </div>
</div>
