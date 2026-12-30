<div class="modal fade" id="confirmationModal" tabindex="-1"
    aria-labelledby="confirmationModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="confirmationModalLabel">
                    Konfirmasi Tindakan
                </h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Tutup">
                </button>
            </div>

            <div class="modal-body">
                <p id="confirmationMessage" class="mb-0">
                    Apakah kamu yakin ingin melanjutkan tindakan ini?
                </p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Batal
                </button>

                <button type="button" class="btn btn-danger"
                    id="confirmActionButton">
                    Ya, Lanjutkan
                </button>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    let activeConfirmation = null;
    let pendingConfirmation = null;
    let isHiding = false;
    let boundConfirmationModal = null;

    function bindConfirmationModalEvents(modalElement) {
        if (boundConfirmationModal === modalElement || typeof modalElement.addEventListener !== 'function') {
            return;
        }

        boundConfirmationModal = modalElement;

        modalElement.addEventListener('hide.bs.modal', function () {
            isHiding = true;
        });

        modalElement.addEventListener('hidden.bs.modal', function () {
            const currentButton = document.getElementById('confirmActionButton');
            const closingConfirmation = activeConfirmation;

            isHiding = false;

            if (closingConfirmation) {
                closingConfirmation.handled = true;
                activeConfirmation = null;
            }

            if (currentButton) {
                currentButton.onclick = null;
                currentButton.disabled = false;
            }

            if (pendingConfirmation) {
                const nextConfirmation = pendingConfirmation;
                pendingConfirmation = null;
                showConfirmation(nextConfirmation.message, nextConfirmation.callback);
            }
        });
    }

    function showConfirmation(message, callback) {
        const modalElement = document.getElementById('confirmationModal');
        const messageElement = document.getElementById('confirmationMessage');
        const confirmButton = document.getElementById('confirmActionButton');

        bindConfirmationModalEvents(modalElement);

        if (isHiding) {
            pendingConfirmation = { message, callback };
            return;
        }

        messageElement.textContent = message;

        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        const state = {
            handled: false,
        };

        activeConfirmation = state;
        confirmButton.disabled = false;

        confirmButton.onclick = function () {
            if (state.handled || activeConfirmation !== state) {
                return;
            }

            state.handled = true;
            confirmButton.disabled = true;
            confirmButton.onclick = null;

            if (typeof modalElement.addEventListener === 'function') {
                isHiding = true;
            }

            modal.hide();

            if (typeof callback === 'function') {
                callback();
            }
        };

        modal.show();
    }
</script>
@endpush
