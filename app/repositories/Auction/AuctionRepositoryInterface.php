<?php

namespace App\Repositories\Auction;

use App\Models\Auction;

interface AuctionRepositoryInterface
{
    public function create(array $data): Auction;
    public function save(Auction $auction) : Auction;
}
