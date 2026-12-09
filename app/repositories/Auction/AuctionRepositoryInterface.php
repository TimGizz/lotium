<?php

namespace App\Repositories\Auction;

use App\Models\Auction;
use Illuminate\Database\Eloquent\Builder;

interface AuctionRepositoryInterface
{
    public function create(array $data): Auction;
    public function save(Auction $auction) : Auction;
    public function getActiveAuctions();
    public function getUserAuctions(int $userId);
    public function filterAuctions(Builder $auctions, string $status) : Builder;
    public function getById(int $id): Auction;
}
