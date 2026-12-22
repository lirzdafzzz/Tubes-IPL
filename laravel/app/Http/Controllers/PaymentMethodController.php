<?php

namespace App\Http\Controllers;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $metodePembayaran = [
            [
                'nama' => 'Transfer Bank',
                'deskripsi' => 'Pembayaran melalui transfer rekening bank.',
            ],
            [
                'nama' => 'E-Wallet',
                'deskripsi' => 'Pembayaran melalui dompet digital.',
            ],
            [
                'nama' => 'COD',
                'deskripsi' => 'Pembayaran dilakukan saat barang diterima.',
            ],
        ];

        return view('pembayaran.index', compact('metodePembayaran'));
    }
}
