<?php

namespace App\Services;

use App\Models\Bid;
use App\Repositories\Auction\AuctionRepositoryInterface;
use App\Repositories\Bid\BidRepositoryInterface;
use Illuminate\Http\Request;

class CatalogService{
    protected AuctionRepositoryInterface $auctionRepository;
    protected BidRepositoryInterface $bidRepository;

    public function __construct(AuctionRepositoryInterface $auctionRepository, BidRepositoryInterface $bidRepository)
    {
        $this->auctionRepository = $auctionRepository;
        $this->bidRepository = $bidRepository;
    }

    public function getActiveAuctions(){
        return $this->auctionRepository->getActiveAuctions();
    }

    public function getById($id){
        $auction = $this->auctionRepository->getById($id);
        $bids = $this->bidRepository->getAuctionBids($auction->id);
        return compact("auction", "bids");
    }
}