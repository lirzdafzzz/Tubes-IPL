<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadBuktiPembayaranRequest;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class PaymentMethodController extends Controller
{
    private const STATUS_PEMBAYARAN_DAPAT_UPLOAD = [
        'pending',
        'belum_bayar',
        'ditolak',
    ];

    private const METODE_PEMBAYARAN = [
        'transfer_bca' => [
            'nama' => 'Transfer BCA',
            'deskripsi' => 'Simulasi pembayaran manual dengan metode transfer BCA.',
            'tujuan_demo' => 'DEMO-BCA-CHOCO-0001',
        ],
        'transfer_mandiri' => [
            'nama' => 'Transfer Mandiri',
            'deskripsi' => 'Simulasi pembayaran manual dengan metode transfer Mandiri.',
            'tujuan_demo' => 'DEMO-MANDIRI-CHOCO-0001',
        ],
        'ewallet_dana' => [
            'nama' => 'DANA',
            'deskripsi' => 'Simulasi pembayaran manual dengan metode DANA.',
            'tujuan_demo' => 'DEMO-DANA-CHOCO',
        ],
        'ewallet_ovo' => [
            'nama' => 'OVO',
            'deskripsi' => 'Simulasi pembayaran manual dengan metode OVO.',
            'tujuan_demo' => 'DEMO-OVO-CHOCO',
        ],
    ];

    public function index(Pesanan $pesanan): View
    {
        $this->authorizeBuyer($pesanan);
        $this->ensureAwaitingPayment($pesanan);

        $pesanan->load('detailPesanans.produk');

        return view('pembayaran.index', [
            'pesanan' => $pesanan,
            'pembayaran' => Pembayaran::where('id_pesanan', $pesanan->id)->first(),
            'metodePembayaran' => self::METODE_PEMBAYARAN,
            'batasBayar' => $pesanan->tanggal_pesan->copy()->addHours(24),
        ]);
    }

    public function upload(UploadBuktiPembayaranRequest $request, Pesanan $pesanan): RedirectResponse
    {
        $this->authorizeBuyer($pesanan);
        $this->ensureAwaitingPayment($pesanan);
        $this->ensurePaymentWindowOpen($pesanan);
        $this->ensurePaymentStatusAllowsUpload($pesanan);

        $buktiBaru = $request->file('bukti_bayar')->store('pembayaran', 'local');
        if ($buktiBaru === false) {
            return back()
                ->withInput()
                ->withErrors(['bukti_bayar' => 'Bukti pembayaran gagal disimpan. Silakan coba kembali.']);
        }

        try {
            $pathLama = DB::transaction(function () use ($request, $pesanan, $buktiBaru) {
                $pesananTerkunci = Pesanan::query()
                    ->lockForUpdate()
                    ->findOrFail($pesanan->id);

                $this->ensureAwaitingPayment($pesananTerkunci);
                $this->ensurePaymentWindowOpen($pesananTerkunci);
                $this->ensurePaymentStatusAllowsUpload($pesananTerkunci);

                $pembayaranLama = Pembayaran::where('id_pesanan', $pesananTerkunci->id)
                    ->lockForUpdate()
                    ->first();

                Pembayaran::updateOrCreate(
                    ['id_pesanan' => $pesananTerkunci->id],
                    [
                        'metode_pembayaran' => $request->validated('metode_pembayaran'),
                        'status_pembayaran' => 'menunggu_verifikasi',
                        'tanggal_bayar' => now(),
                        'bukti_bayar' => $buktiBaru,
                        'alasan_tolak' => null,
                        'diverifikasi_at' => null,
                    ]
                );

                return $pembayaranLama?->bukti_bayar;
            });
        } catch (Throwable $exception) {
            try {
                $this->deleteIfUnreferenced($buktiBaru);
            } catch (Throwable $cleanupException) {
                Log::warning('Gagal membersihkan bukti pembayaran setelah penyimpanan gagal.', [
                    'path' => $buktiBaru,
                    'exception' => $cleanupException,
                ]);
            }

            throw $exception;
        }

        if ($pathLama !== null && $pathLama !== $buktiBaru) {
            $this->deleteIfUnreferenced($pathLama);
        }

        return redirect()
            ->route('pembayaran.index', $pesanan)
            ->with('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi Admin.');
    }

    private function authorizeBuyer(Pesanan $pesanan): void
    {
        $belongsToBuyer = $pesanan->pembeli()
            ->whereHas('user', fn (Builder $query) => $query->whereKey(Auth::id()))
            ->exists();

        abort_unless($belongsToBuyer, 403);
    }

    private function ensureAwaitingPayment(Pesanan $pesanan): void
    {
        abort_unless($pesanan->status_pesanan === 'menunggu_pembayaran', 403);
    }

    private function ensurePaymentWindowOpen(Pesanan $pesanan): void
    {
        $batasBayar = $pesanan->tanggal_pesan->copy()->addHours(24);

        if (now()->greaterThanOrEqualTo($batasBayar)) {
            throw ValidationException::withMessages([
                'bukti_bayar' => 'Batas pembayaran 24 jam sejak pesanan dibuat telah berakhir.',
            ]);
        }
    }

    private function ensurePaymentStatusAllowsUpload(Pesanan $pesanan): void
    {
        $statusPembayaran = Pembayaran::where('id_pesanan', $pesanan->id)
            ->value('status_pembayaran');

        if (
            $statusPembayaran === null
            || in_array($statusPembayaran, self::STATUS_PEMBAYARAN_DAPAT_UPLOAD, true)
        ) {
            return;
        }

        $pesan = $statusPembayaran === 'menunggu_verifikasi'
            ? 'Bukti pembayaran sedang menunggu verifikasi Admin.'
            : 'Status pembayaran saat ini tidak memungkinkan unggah bukti.';

        throw ValidationException::withMessages([
            'bukti_bayar' => $pesan,
        ]);
    }

    private function deleteIfUnreferenced(?string $path): void
    {
        if ($path === null || $path === '') {
            return;
        }

        try {
            if (Pembayaran::where('bukti_bayar', $path)->exists()) {
                return;
            }
        } catch (Throwable $exception) {
            Log::warning('Referensi bukti pembayaran tidak dapat diperiksa; file dipertahankan.', [
                'path' => $path,
                'exception' => $exception,
            ]);

            return;
        }

        if (!Storage::disk('local')->delete($path)) {
            Log::warning('Gagal menghapus file bukti pembayaran yang tidak lagi direferensikan.', [
                'path' => $path,
            ]);
        }
    }
}
