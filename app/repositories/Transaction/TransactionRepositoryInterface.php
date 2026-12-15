<?php

namespace App\Repositories\Transaction;


interface TransactionRepositoryInterface
{
    public function create($data);
    public function getWalletTransactions($walletId);
}
