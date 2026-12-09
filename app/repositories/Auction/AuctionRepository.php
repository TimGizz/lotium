<?php

namespace App\Repositories\Auction;

use App\Models\Auction;
use Illuminate\Database\Eloquent\Builder;

class AuctionRepository implements AuctionRepositoryInterface
{
    public function create(array $data): Auction{
        return Auction::create($data);
    }
    public function save(Auction $auction) : Auction{
        $auction->save();
        return $auction;
    }

    public function getActiveAuctions(){
        return Auction::select("*")->where("ends_at",">", now())->where("status", "active")->latest()->get();
    }

    public function getUserAuctions(int $userId) : Builder{
        return Auction::select("*")->where("user_id",$userId);
    }

    public function filterAuctions(Builder $auctions, string $status) : Builder{
        return $auctions->where("status",$status);
    }

    public function getById(int $id): Auction{
        return Auction::withSeller()->findOrFail($id);
    }
}
