<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Repository\AuthRepository;
use App\Repositories\Repository\UserRepository;
use App\Repositories\Interface\AuthRepositoryInterface;
use App\Repositories\Interface\UserRepositoryInterface;
use App\Repositories\Interface\BlogRepositoryInterface;
use App\Repositories\Repository\BlogRepository;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(BlogRepositoryInterface::class, BlogRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        if (config('app.env') !== 'local') {
            URL::forceScheme('https');
        }

        //Chỉ chia sẻ dữ liệu cho sunworld_search.blade 
        View::composer(['sunworld.sunworld_search'], function ($view) {
            $view->with('order_code', Session::get('order_code'))
                ->with('order_detail', Session::get('orderDetail'));
        });
    }
}
