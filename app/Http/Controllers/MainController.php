<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Bid;
use App\Models\Wallet;
use App\Services\CatalogService;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    public function index(CatalogService $catalogService){
        $auctions = $catalogService->getActiveAuctions();
        return view("main", compact("auctions"));
    }

    public function auction(CatalogService $catalogService, $id){
        $data = $catalogService->getById($id);
        return view("auction", $data);
    }
}
