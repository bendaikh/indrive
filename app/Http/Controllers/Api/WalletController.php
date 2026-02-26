<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TransactionResource;
use App\Http\Resources\WalletResource;
use App\Services\WalletService;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    /**
     * Get wallet information
     */
    public function index(Request $request)
    {
        $wallet = $this->walletService->getOrCreateWallet($request->user());

        return response()->json([
            'success' => true,
            'data' => new WalletResource($wallet),
        ]);
    }

    /**
     * Get transaction history
     */
    public function transactions(Request $request)
    {
        $transactions = $this->walletService->getTransactionHistory(
            $request->user(),
            $request->input('per_page', 20)
        );

        return response()->json([
            'success' => true,
            'data' => TransactionResource::collection($transactions),
            'meta' => [
                'current_page' => $transactions->currentPage(),
                'last_page' => $transactions->lastPage(),
                'per_page' => $transactions->perPage(),
                'total' => $transactions->total(),
            ],
        ]);
    }

    /**
     * Request withdrawal (placeholder - would need payment integration)
     */
    public function withdraw(Request $request)
    {
        $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        try {
            $transaction = $this->walletService->debitWallet(
                $request->user(),
                $request->input('amount'),
                'withdrawal',
                'Withdrawal request'
            );

            return response()->json([
                'success' => true,
                'message' => 'Withdrawal request processed successfully',
                'data' => new TransactionResource($transaction),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
