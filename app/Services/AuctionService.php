<?php

namespace App\Services;

use App\Repositories\Auction\AuctionRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AuctionService{
    protected ?string $imageName = null;
    protected AuctionRepositoryInterface $auctionRepository;

    public function __construct(AuctionRepositoryInterface $auctionRepository)
    {
        $this->auctionRepository = $auctionRepository;
    }

    public function createImage(Request $request){
        if($request->hasFile("image")){
            $file = $request->file("image");
            $name_image = time() . "_" . uniqid() . "." .$file->getClientOriginalExtension();
            $file->move(public_path("image/auctions"), $name_image);
            $this->imageName = $name_image;
        }
        return $this;
    }

    public function create(Request $request,int $user_id){
        $data = $request->validated();
        $data["user_id"] = $user_id;
        $data["current_price"] = $data["starting_price"];
        $data["status"] = "created";
        $data["image"] = $this->imageName;
        $data["ends_at"] = Carbon::createFromFormat('Y-m-d\TH:i', $data["ends_at"],'Europe/Moscow')->utc();

        $this->auctionRepository->create($data);
        return $this;
    }
}