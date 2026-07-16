<?php

namespace App\Providers;

use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('ubah-status-reservasi', function (User $user, Reservasi $reservasi) {
            return $user->role === 'admin_lapangan';
        });
    }
}