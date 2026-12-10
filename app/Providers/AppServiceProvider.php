<?php

namespace App\Providers;

use App\Models\Book;
use Illuminate\Support\ServiceProvider;
use App\Models\User;
use App\Policies\Admin\UserPolicy;
use App\Policies\Books\BookPolicy;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Book::class, BookPolicy::class);
    }
}
