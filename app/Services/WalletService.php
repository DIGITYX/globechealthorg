<?php

namespace App\Services;

use App\Exceptions\InsufficientWalletBalanceException;
use App\Models\InstituteWallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class WalletService
{
    public function getOrCreateWallet(int $instituteId): InstituteWallet
    {
        $wallet = InstituteWallet::where('institute_id', $instituteId)->first();

        if (!$wallet) {
            $wallet = InstituteWallet::create([
                'institute_id' => $instituteId,
                'balance' => 0.00,
                'total_credited' => 0.00,
                'total_debited' => 0.00,
            ]);
        }

        return $wallet;
    }

    public function credit(
        int $instituteId,
        float $amount,
        string $purpose,
        ?string $note,
        string $performedByType,
        ?int $performedById,
        ?string $referenceId
    ): WalletTransaction {
        if ($amount <= 0) {
            throw new \InvalidArgumentException("Credit amount must be greater than zero.");
        }

        return DB::transaction(function () use (
            $instituteId, $amount, $purpose, $note,
            $performedByType, $performedById, $referenceId
        ) {
            $wallet = DB::table('institute_wallets')
                ->where('institute_id', $instituteId)
                ->lockForUpdate()
                ->first();

            if (!$wallet) {
                $this->getOrCreateWallet($instituteId);
                $wallet = DB::table('institute_wallets')
                    ->where('institute_id', $instituteId)
                    ->lockForUpdate()
                    ->first();
            }

            $balanceBefore = (float) $wallet->balance;
            $balanceAfter = $balanceBefore + $amount;

            DB::table('institute_wallets')
                ->where('institute_id', $instituteId)
                ->update([
                    'balance' => $balanceAfter,
                    'total_credited' => DB::raw("total_credited + {$amount}"),
                    'updated_at' => now(),
                ]);

            $transaction = WalletTransaction::create([
                'institute_id' => $instituteId,
                'type' => 'credit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'purpose' => $purpose,
                'reference_id' => $referenceId,
                'note' => $note,
                'performed_by_type' => $performedByType,
                'performed_by_id' => $performedById,
            ]);

            return $transaction;
        });
    }

    public function debit(
        int $instituteId,
        float $amount,
        string $purpose,
        string $referenceId,
        string $performedByType,
        ?int $performedById,
        ?string $note = null,
        ?string $documentMode = null
    ): WalletTransaction {
        if ($amount <= 0) {
            throw new \InvalidArgumentException("Debit amount must be greater than zero.");
        }

        return DB::transaction(function () use (
            $instituteId, $amount, $purpose, $referenceId,
            $performedByType, $performedById, $note, $documentMode
        ) {
            $wallet = DB::table('institute_wallets')
                ->where('institute_id', $instituteId)
                ->lockForUpdate()
                ->first();

            if (!$wallet) {
                $this->getOrCreateWallet($instituteId);
                $wallet = DB::table('institute_wallets')
                    ->where('institute_id', $instituteId)
                    ->lockForUpdate()
                    ->first();
            }

            $balanceBefore = (float) $wallet->balance;

            if ($balanceBefore < $amount) {
                throw new InsufficientWalletBalanceException(
                    $instituteId,
                    $amount,
                    $balanceBefore
                );
            }

            $balanceAfter = $balanceBefore - $amount;

            DB::table('institute_wallets')
                ->where('institute_id', $instituteId)
                ->update([
                    'balance' => $balanceAfter,
                    'total_debited' => DB::raw("total_debited + {$amount}"),
                    'updated_at' => now(),
                ]);

            $transaction = WalletTransaction::create([
                'institute_id' => $instituteId,
                'type' => 'debit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'purpose' => $purpose,
                'reference_id' => $referenceId,
                'document_mode' => $documentMode,
                'note' => $note,
                'performed_by_type' => $performedByType,
                'performed_by_id' => $performedById,
            ]);

            return $transaction;
        });
    }

    public function hasSufficientBalance(int $instituteId, float $amount): bool
    {
        $wallet = DB::table('institute_wallets')
            ->where('institute_id', $instituteId)
            ->first();

        if (!$wallet) {
            return false;
        }

        return (float) $wallet->balance >= $amount;
    }
}
