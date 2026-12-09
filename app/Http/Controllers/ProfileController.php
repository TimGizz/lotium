<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateAuction;
use App\Models\Wallet;
use App\Services\AuctionService;
use App\Services\CatalogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index(){
        return view("profile");
    }

    public function auctions(Request $request, AuctionService $auctionsService){
        $auctions = $auctionsService->getUserAuctions(Auth::id(), $request->query("status"));
        return view("profile/auctions/auctions", compact("auctions"));
    }

    public function auctions_create(){
        return view("profile/auctions/create");
    }

    public function lots_store(CreateAuction $request, AuctionService $auctionService){
        // dd($request);
        $auctionService->createImage($request)->create($request, Auth::id());
        return redirect("/profile/lots");
    }
}
