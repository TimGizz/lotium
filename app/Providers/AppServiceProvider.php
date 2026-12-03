<?php

namespace App\Providers;

use App\Repositories\Auction\AuctionRepository;
use App\Repositories\Auction\AuctionRepositoryInterface;
use App\View\Composers\HeaderComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            AuctionRepositoryInterface::class,
            AuctionRepository::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer("components.header", HeaderComposer::class);
    }
}
