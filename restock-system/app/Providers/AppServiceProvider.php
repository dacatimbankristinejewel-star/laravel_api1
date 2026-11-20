<?php

namespace App\Providers;

use App\Models\RestockRequest;
use App\Policies\V1\RestockRequestPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(RestockRequest::class, RestockRequestPolicy::class);
    }
}
