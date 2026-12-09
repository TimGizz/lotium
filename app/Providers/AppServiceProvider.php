<?php

namespace App\Providers;

use App\Repositories\Auction\AuctionRepository;
use App\Repositories\Auction\AuctionRepositoryInterface;
use App\Repositories\Bid\BidRepository;
use App\Repositories\Bid\BidRepositoryInterface;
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

        $this->app->bind(
            BidRepositoryInterface::class,
            BidRepository::class,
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
