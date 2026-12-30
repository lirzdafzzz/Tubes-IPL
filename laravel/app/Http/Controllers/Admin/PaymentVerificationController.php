<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectPaymentRequest;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentVerificationController extends Controller
{
    public function index(): View
    {
        $pembayarans = Pembayaran::with(['pesanan.pembeli.user'])
            ->where('status_pembayaran', 'menunggu_verifikasi')
            ->orderBy('tanggal_bayar')
            ->paginate(15);

        return view('admin.pembayaran.index', compact('pembayarans'));
    }

    public function show(Pembayaran $pembayaran): View
    {
        $pembayaran->load([
            'pesanan.pembeli.user',
            'pesanan.detailPesanans.produk',
        ]);

        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function downloadProof(Pembayaran $pembayaran): StreamedResponse
    {
        $path = $pembayaran->bukti_bayar;
        $disk = Storage::disk('local');

        abort_unless($path && $disk->exists($path), 404);

        return $disk->download($path, basename($path));
    }

    public function approve(Pembayaran $pembayaran): RedirectResponse
    {
        DB::transaction(function () use ($pembayaran) {
            [$lockedPayment, $pesanan, $buyer] = $this->lockPendingPayment($pembayaran);

            $lockedPayment->update([
                'status_pembayaran' => 'valid',
                'alasan_tolak' => null,
                'diverifikasi_at' => now(),
            ]);
            $pesanan->update(['status_pesanan' => 'dibayar']);

            $this->notifyBuyer(
                $buyer,
                "Pembayaran pesanan #{$pesanan->id} telah disetujui. Pesanan akan diproses."
            );
        });

        return redirect()
            ->route('admin.pembayaran.show', $pembayaran)
            ->with('success', 'Pembayaran berhasil disetujui.');
    }

    public function reject(RejectPaymentRequest $request, Pembayaran $pembayaran): RedirectResponse
    {
        $alasan = $request->validated('alasan_tolak');

        DB::transaction(function () use ($pembayaran, $alasan) {
            [$lockedPayment, $pesanan, $buyer] = $this->lockPendingPayment($pembayaran);

            $lockedPayment->update([
                'status_pembayaran' => 'ditolak',
                'alasan_tolak' => $alasan,
                'diverifikasi_at' => now(),
            ]);

            $this->notifyBuyer(
                $buyer,
                "Pembayaran pesanan #{$pesanan->id} ditolak. Alasan: {$alasan}"
            );
        });

        return redirect()
            ->route('admin.pembayaran.show', $pembayaran)
            ->with('success', 'Pembayaran ditolak dan alasan telah dikirim kepada pembeli.');
    }

    private function lockPendingPayment(Pembayaran $pembayaran): array
    {
        $lockedPayment = Pembayaran::query()
            ->lockForUpdate()
            ->findOrFail($pembayaran->id);

        abort_unless(
            $lockedPayment->status_pembayaran === 'menunggu_verifikasi',
            409,
            'Pembayaran ini sudah tidak menunggu verifikasi.'
        );

        $pesanan = Pesanan::with('pembeli.user')
            ->lockForUpdate()
            ->findOrFail($lockedPayment->id_pesanan);

        abort_unless(
            $pesanan->status_pesanan === 'menunggu_pembayaran',
            409,
            'Status pesanan sudah berubah dan tidak dapat diproses.'
        );

        $buyer = $pesanan->pembeli?->user;
        abort_unless($buyer instanceof User, 409, 'Akun pembeli untuk pesanan tidak tersedia.');

        return [$lockedPayment, $pesanan, $buyer];
    }

    private function notifyBuyer(User $buyer, string $message): void
    {
        Notifikasi::create([
            'id_user' => $buyer->id,
            'jenis_notifikasi' => 'pembayaran',
            'isi_pesan' => $message,
            'status_baca' => false,
            'tanggal_kirim' => now(),
        ]);
    }
}
