<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateAuction;
use App\Models\Wallet;
use App\Services\AuctionService;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index(){
        return view("profile");
    }

    public function lots(){
        return view("profile/lots/lots");
    }

    public function lots_create(){
        return view("profile/lots/create");
    }

    public function lots_store(CreateAuction $request, AuctionService $auctionService){
        // dd($request);
        $auctionService->createImage($request)->create($request, Auth::id());
        return redirect("/profile/lots");
    }
}
