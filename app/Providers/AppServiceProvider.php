<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\ShortUrlRepositoryInterface;
use App\Repositories\ShortUrlRepository;
use Illuminate\Pagination\Paginator;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
  
    $this->app->bind(
    \App\Repositories\InvitationRepositoryInterface::class,
    \App\Repositories\InvitationRepository::class
);

$this->app->bind(
    \App\Repositories\CompanyRepositoryInterface::class,
    \App\Repositories\CompanyRepository::class
);

    $this->app->bind(
    ShortUrlRepositoryInterface::class,
    ShortUrlRepository::class
);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
           //Paginator::useBootstrap();
    }
}
