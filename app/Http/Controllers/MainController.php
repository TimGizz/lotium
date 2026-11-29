<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    public function index(){
        return view("main");
    }
}
