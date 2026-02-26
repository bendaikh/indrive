<?php

namespace App\Services;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Exception;

class WalletService
{
    /**
     * Get or create wallet for user
     */
    public function getOrCreateWallet(User $user): Wallet
    {
        return Wallet::firstOrCreate(
            ['user_id' => $user->id],
            [
                'balance' => 0,
                'total_earned' => 0,
                'total_withdrawn' => 0,
            ]
        );
    }

    /**
     * Credit wallet
     */
    public function creditWallet(
        User $user,
        float $amount,
        string $type,
        string $description,
        ?int $rideId = null
    ): Transaction {
        if ($amount <= 0) {
            throw new Exception('Amount must be greater than zero.');
        }

        DB::beginTransaction();

        try {
            $wallet = $this->getOrCreateWallet($user);
            
            $balanceBefore = $wallet->balance;
            $balanceAfter = $balanceBefore + $amount;

            // Update wallet
            $wallet->update([
                'balance' => $balanceAfter,
                'total_earned' => $wallet->total_earned + $amount,
            ]);

            // Create transaction
            $transaction = Transaction::create([
                'wallet_id' => $wallet->id,
                'ride_id' => $rideId,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => $description,
            ]);

            DB::commit();

            return $transaction;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Debit wallet
     */
    public function debitWallet(
        User $user,
        float $amount,
        string $type,
        string $description,
        ?int $rideId = null
    ): Transaction {
        if ($amount <= 0) {
            throw new Exception('Amount must be greater than zero.');
        }

        DB::beginTransaction();

        try {
            $wallet = $this->getOrCreateWallet($user);

            if ($wallet->balance < $amount) {
                throw new Exception('Insufficient wallet balance.');
            }

            $balanceBefore = $wallet->balance;
            $balanceAfter = $balanceBefore - $amount;

            // Update wallet
            $wallet->update([
                'balance' => $balanceAfter,
            ]);

            if ($type === 'withdrawal') {
                $wallet->increment('total_withdrawn', $amount);
            }

            // Create transaction
            $transaction = Transaction::create([
                'wallet_id' => $wallet->id,
                'ride_id' => $rideId,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => $description,
            ]);

            DB::commit();

            return $transaction;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get wallet balance
     */
    public function getBalance(User $user): float
    {
        $wallet = $this->getOrCreateWallet($user);
        return (float) $wallet->balance;
    }

    /**
     * Get transaction history
     */
    public function getTransactionHistory(User $user, int $perPage = 20)
    {
        $wallet = $this->getOrCreateWallet($user);
        
        return Transaction::where('wallet_id', $wallet->id)
            ->with('ride')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}
