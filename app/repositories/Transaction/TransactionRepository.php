<?php

namespace App\Repositories\Transaction;

use App\Models\Transaction;

class TransactionRepository implements TransactionRepositoryInterface
{
    public function create($data){
        return Transaction::create($data);
    }
    public function getWalletTransactions($walletId){
        return Transaction::select(
            "order_id",
            "amount",
            "type",
            "description",
            "created_at",
            )->where("wallet_id", $walletId)->get();
    }
}
