<?php

namespace App\Repositories\Wallet;


interface WalletRepositoryInterface
{
    public function getUserBalance(int $userId);
    public function getUserBalanceForUpdate(int $userId);
    public function increaseBalance(string $amount, int $userId);
    public function decreaseBalance(string $amount, int $userId);
}
