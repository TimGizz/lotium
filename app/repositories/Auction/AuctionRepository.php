<?php

namespace App\Repositories\Auction;

use App\Models\Auction;

class AuctionRepository implements AuctionRepositoryInterface
{
    public function create(array $data): Auction{
        return Auction::create($data);
    }
    public function save(Auction $auction) : Auction{
        $auction->save();
        return $auction;
    }
}
