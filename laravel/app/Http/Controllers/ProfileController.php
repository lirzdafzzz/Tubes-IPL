<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        if ($user->role === 'pembeli') {
            $user->pembeli()->firstOrCreate(['id_user' => $user->id]);
        } elseif ($user->role === 'penjual') {
            $user->penjual()->firstOrCreate(
                ['id_user' => $user->id],
                ['nama_toko' => $user->name . ' Store']
            );
        }

        $user->load(['pembeli', 'penjual', 'admin']);

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        if ($user->role === 'pembeli') {
            $rules['tanggal_lahir'] = ['nullable', 'date', 'before_or_equal:today'];
            $rules['alamat_pengiriman'] = ['nullable', 'string', 'max:1000'];
        }

        if ($user->role === 'penjual') {
            $rules['nama_toko'] = ['required', 'string', 'max:100'];
            $rules['deskripsi_toko'] = ['nullable', 'string', 'max:1000'];
            $rules['alamat_toko'] = ['nullable', 'string', 'max:1000'];
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($request, $validated, $user) {
            $foto = $user->foto;

            if ($request->hasFile('foto')) {
                $newFoto = $request->file('foto')->store('profiles', 'public');

                if ($foto && Storage::disk('public')->exists($foto)) {
                    Storage::disk('public')->delete($foto);
                }

                $foto = $newFoto;
            }

            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'foto' => $foto,
            ]);

            if ($user->role === 'pembeli') {
                $user->pembeli()->updateOrCreate(
                    ['id_user' => $user->id],
                    [
                        'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                        'alamat_pengiriman' => $validated['alamat_pengiriman'] ?? null,
                    ]
                );
            }

            if ($user->role === 'penjual') {
                $user->penjual()->updateOrCreate(
                    ['id_user' => $user->id],
                    [
                        'nama_toko' => $validated['nama_toko'],
                        'deskripsi_toko' => $validated['deskripsi_toko'] ?? null,
                        'alamat_toko' => $validated['alamat_toko'] ?? null,
                    ]
                );
            }
        });

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
