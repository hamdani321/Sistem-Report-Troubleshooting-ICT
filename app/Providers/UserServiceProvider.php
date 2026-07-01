<?php

namespace App\Providers;

use App\Interfaces\UserServiceInterface;
use Illuminate\Support\ServiceProvider;
use UserService;

class UserServiceProvider extends ServiceProvider
{
    public array $singletons = [
        UserServiceInterface::class => UserService::class
    ];
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
