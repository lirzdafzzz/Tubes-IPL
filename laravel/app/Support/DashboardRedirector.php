<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

class DashboardRedirector
{
    public function for(User $user): ?string
    {
        $routeName = [
            'pembeli' => 'dashboard.pembeli',
            'penjual' => 'dashboard.penjual',
            'admin' => 'dashboard.admin',
        ][$user->role] ?? null;

        return $routeName && Route::has($routeName)
            ? route($routeName)
            : null;
    }
}
