<?php

namespace App\Repositories\Bid;


interface BidRepositoryInterface
{
    public function getAuctionBids(int $auctionId);
}
