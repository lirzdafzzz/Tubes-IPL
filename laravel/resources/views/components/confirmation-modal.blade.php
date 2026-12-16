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
    function showConfirmation(message, callback) {
        const modalElement = document.getElementById('confirmationModal');
        const messageElement = document.getElementById('confirmationMessage');
        const confirmButton = document.getElementById('confirmActionButton');

        messageElement.textContent = message;

        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

        confirmButton.onclick = function () {
            modal.hide();

            if (typeof callback === 'function') {
                callback();
            }
        };

        modal.show();
    }
</script>
@endpush
