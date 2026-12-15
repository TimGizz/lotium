<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateAuction;
use App\Http\Requests\DepositRequest;
use App\Http\Requests\WithdrawRequest;
use App\Models\Wallet;
use App\Services\AuctionService;
use App\Services\CatalogService;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index(){
        return view("profile");
    }

    public function updateTimezone(Request $request){
        $validated = $request->validate(["timezone"=>"required","timezone"]);
        $request->user()->update(['timezone' => $validated["timezone"]]);
        return response()->noContent();
    }

    public function auctions(Request $request, AuctionService $auctionsService){
        $auctions = $auctionsService->getUserAuctions(Auth::id(), $request->query("status"));
        return view("profile/auctions/auctions", compact("auctions"));
    }

    public function auctions_create(){
        return view("profile/auctions/create");
    }

    public function auctions_store(CreateAuction $request, AuctionService $auctionService){
        // dd($request);
        $auctionService->createImage($request)->create($request, Auth::id());
        return redirect("/profile/lots");
    }



    public function wallet(WalletService $walletService){
        $data = $walletService->getUserWallet();
        return view("profile/wallet/wallet", $data);
    }

    public function deposit(DepositRequest $request, WalletService $walletService){
        // $request->validate(["deposit_amount" => ["required", "numeric", "min:10", "decimal:0,2"]]);
        $walletService->deposit($request->input("deposit_amount"));
        return redirect("/profile/wallet");
    }

    public function withdraw(WithdrawRequest $request, WalletService $walletService){
        $walletService->withdraw($request->input("withdraw_amount"));
        return redirect("/profile/wallet");
    }
}
