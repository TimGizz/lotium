<?php

namespace App\Repositories\Wallet;

use App\Models\Wallet;
use App\Repositories\Wallet\WalletRepositoryInterface;

class WalletRepository implements WalletRepositoryInterface
{
    public function getUserBalance(int $userId){
        return Wallet::select("id","balance")->where("user_id", $userId)->first();
    }
    public function getUserBalanceForUpdate(int $userId){
        return Wallet::where("user_id", $userId)->lockForUpdate()->first();
    }
    public function increaseBalance(string $amount, int $userId){
        return Wallet::where("user_id", $userId)->increment("balance", $amount);
    }
    public function decreaseBalance(string $amount, int $userId){
        return Wallet::where("user_id", $userId)->decrement("balance", $amount);
    }
}
