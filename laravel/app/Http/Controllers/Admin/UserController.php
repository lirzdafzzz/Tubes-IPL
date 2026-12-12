<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Menampilkan daftar user dengan pencarian, filter role, filter status, dan pagination.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $role = trim((string) $request->query('role', ''));
        $status = trim((string) $request->query('status', ''));

        $query = User::with('admin');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (in_array($role, ['pembeli', 'penjual', 'admin'], true)) {
            $query->where('role', $role);
        }

        if (in_array($status, ['aktif', 'nonaktif'], true)) {
            $query->where('status', $status);
        }

        $users = $query->latest()->paginate(8);

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
            'role' => $role,
            'status' => $status,
        ]);
    }

    /**
     * Menampilkan form edit data user (dan jabatan bila user adalah admin).
     */
    public function edit(User $user)
    {
        $user->load('admin');

        return view('admin.users.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Memperbarui data user di tabel users dan jabatan di tabel admins.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();

        if ($request->user()->id === $user->id && $validated['status'] === 'nonaktif') {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        DB::transaction(function () use ($user, $validated) {
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'status' => $validated['status'],
            ]);

            if ($user->role === 'admin') {
                Admin::updateOrCreate(
                    ['user_id' => $user->id],
                    ['jabatan' => $validated['jabatan'] ?? null]
                );
            }
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    /**
     * Mengaktifkan atau menonaktifkan status user.
     */
    public function toggleStatus(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $statusBaru = $user->status === 'aktif' ? 'nonaktif' : 'aktif';
        $user->update(['status' => $statusBaru]);

        $pesanStatus = $statusBaru === 'aktif' ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$pesanStatus}.");
    }

    /**
     * Menghapus user selain akun admin yang sedang login.
     */
    public function destroy(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        try {
            $nama = $user->name;
            $user->delete();

            return redirect()
                ->route('admin.users.index')
                ->with('success', "Akun {$nama} berhasil dihapus.");
        } catch (QueryException $e) {
            return back()->with('error', 'Akun tidak dapat dihapus karena masih memiliki riwayat transaksi terkait. Nonaktifkan akun sebagai gantinya.');
        }
    }
}
