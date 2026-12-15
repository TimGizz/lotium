<?php

namespace App\Providers;

use App\Repositories\Auction\AuctionRepository;
use App\Repositories\Auction\AuctionRepositoryInterface;
use App\Repositories\Bid\BidRepository;
use App\Repositories\Bid\BidRepositoryInterface;
use App\Repositories\Transaction\TransactionRepository;
use App\Repositories\Transaction\TransactionRepositoryInterface;
use App\Repositories\Wallet\WalletRepository;
use App\Repositories\Wallet\WalletRepositoryInterface;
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

        $this->app->bind(
            WalletRepositoryInterface::class,
            WalletRepository::class,
        );

        $this->app->bind(
            TransactionRepositoryInterface::class,
            TransactionRepository::class,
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
