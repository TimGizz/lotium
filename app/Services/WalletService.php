<?php

namespace App\Services;


use App\Repositories\Transaction\TransactionRepositoryInterface;
use App\Repositories\Wallet\WalletRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletService{
    protected WalletRepositoryInterface $walletRepository;
    protected TransactionRepositoryInterface $transactionRepository;

    public function __construct(WalletRepositoryInterface $walletRepository, TransactionRepositoryInterface $transactionRepository)
    {
        $this->walletRepository = $walletRepository;
        $this->transactionRepository = $transactionRepository;
    }
    public function getUserWallet(){
        $wallet = $this->walletRepository->getUserBalance(Auth::id());
        $transactions = $this->transactionRepository->getWalletTransactions($wallet->id)->reverse();
        return compact("wallet","transactions");
    }
    public function getUserBalance(){
        $wallet = $this->walletRepository->getUserBalance(Auth::id());
        return $wallet;
    }
    public function deposit(string $amount){
        DB::transaction(function() use($amount) {
            $userId = Auth::id();
            $wallet = $this->walletRepository->getUserBalanceForUpdate($userId);
            $maxBalance = '9999999999.99';

            if(!$wallet | bcadd($wallet->balance, $amount, 2) > $maxBalance){
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "deposit_amount" => "Максимальная сумма на балансе 9 999 999 999.99 ₽."
                ]);
            }

            $this->walletRepository->increaseBalance($amount, $userId);
            $this->transactionRepository->create([
                "wallet_id" => $wallet->id,
                "amount" => $amount,
                "description" => "Пополнение баланса",
                "type" => "deposit",
            ]);
        }); 
    }
    public function withdraw(string $amount){
        DB::transaction(function() use($amount) {
            $userId = Auth::id();
            $wallet = $this->walletRepository->getUserBalanceForUpdate($userId);

            if(!$wallet || bccomp($wallet->balance, $amount, 2) < 0){
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "withdraw_amount" => "Недостаточно средств на балансе"
                ]);
            }

            $this->walletRepository->decreaseBalance($amount, $userId);
            $this->transactionRepository->create([
                "wallet_id" => $wallet->id,
                "amount" => $amount,
                "description" => "Вывод средств",
                "type" => "withdraw",
            ]);
        }); 
        
    }
}