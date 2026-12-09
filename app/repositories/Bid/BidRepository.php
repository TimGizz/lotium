<?php

namespace App\Repositories\Bid;

use App\Models\Auction;
use App\Models\Bid;
use Illuminate\Database\Eloquent\Builder;

class BidRepository implements BidRepositoryInterface
{
    public function getAuctionBids(int $auctionId){
        return Bid::user()->where("auction_id", $auctionId)->get();
    }
}
