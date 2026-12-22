<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Pembeli;
use App\Models\Penjual;
use App\Models\User;
use App\Support\DashboardRedirector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(
        RegisterRequest $request,
        DashboardRedirector $dashboardRedirector
    ): RedirectResponse {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
                'status' => 'aktif',
            ]);

            if ($data['role'] === 'pembeli') {
                Pembeli::create([
                    'id_user' => $user->id,
                    'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
                    'alamat_pengiriman' => $data['alamat_pengiriman'] ?? null,
                ]);
            } else {
                Penjual::create([
                    'id_user' => $user->id,
                    'nama_toko' => $data['nama_toko'],
                    'deskripsi_toko' => $data['deskripsi_toko'] ?? null,
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        $destination = $dashboardRedirector->for($user) ?? route('home');

        return redirect()->intended($destination);
    }
}
