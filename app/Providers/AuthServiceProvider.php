<?php

namespace App\Providers;

use App\Models\Kota;
use App\Policies\KotaPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
    Kota::class => KotaPolicy::class 

    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('baca-kota', function ($user, $kota) {
            return $user->id == $kota->user_id;
        });
    }
}
