<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::with(['pembeli.user', 'detailPesanans'])
            ->latest('tanggal_pesan');

        if ($request->filled('status')) {
            $query->where('status_pesanan', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhereHas('pembeli.user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $pesanans = $query->paginate(10)->withQueryString();
        $statusList = Pesanan::query()
            ->select('status_pesanan')
            ->distinct()
            ->pluck('status_pesanan');

        return view('admin.pesanan.index', compact('pesanans', 'statusList'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['pembeli.user', 'detailPesanans.produk']);

        return view('admin.pesanan.detail', compact('pesanan'));
    }
}