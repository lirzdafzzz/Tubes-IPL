@props([
    'id' => 'globalConfirmModal',
    'title' => 'Konfirmasi Aksi',
    'message' => 'Apakah Anda yakin ingin melanjutkan aksi ini?',
    'confirmText' => 'Ya, Lanjutkan',
    'cancelText' => 'Batal',
])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold" id="{{ $id }}Label">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body pt-0 text-secondary" id="{{ $id }}Message">
                {{ $message }}
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">{{ $cancelText }}</button>
                <form id="{{ $id }}Form" method="POST" action="">
                    @csrf
                    <input type="hidden" name="_method" id="{{ $id }}Method" value="DELETE">
                    <button type="submit" class="btn btn-danger" id="{{ $id }}Submit">{{ $confirmText }}</button>
                </form>
            </div>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('{{ $id }}');
    if (!modalEl) return;

    modalEl.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        const action = trigger.getAttribute('data-confirm-action') || '';
        const method = trigger.getAttribute('data-confirm-method') || 'DELETE';
        const title = trigger.getAttribute('data-confirm-title') || 'Konfirmasi Aksi';
        const message = trigger.getAttribute('data-confirm-message') || 'Apakah Anda yakin ingin melanjutkan aksi ini?';
        const btnText = trigger.getAttribute('data-confirm-btn') || 'Ya, Lanjutkan';
        const btnClass = trigger.getAttribute('data-confirm-btn-class') || 'btn-danger';

        document.getElementById('{{ $id }}Label').textContent = title;
        document.getElementById('{{ $id }}Message').textContent = message;
        document.getElementById('{{ $id }}Form').setAttribute('action', action);
        document.getElementById('{{ $id }}Method').value = method;

        const submitBtn = document.getElementById('{{ $id }}Submit');
        submitBtn.textContent = btnText;
        submitBtn.className = 'btn ' + btnClass;
    });
});
</script>
@endpush
@endonce
