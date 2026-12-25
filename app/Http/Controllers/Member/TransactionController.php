<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Method to show transactions history based on current logged on member
     */
    public function index(): View
    {
        $user = Auth::user();

        if (! $user) {
            abort(403);
        }

        $transactions = Transaction::with('status')->where('member_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->orderBy('status_id', 'asc')
            ->get();

        return view('member.transactions_history', compact('user', 'transactions'));
    }

    /**
     * Method to show detail transaction
     */
    public function show(Transaction $transaction): View
    {
        $user = Auth::user();

        // Members may only see their own transactions
        abort_unless($transaction->member_id === $user?->id, 404);

        $transaction->load([
            'service_type',
            'transaction_details.price_list.item',
            'transaction_details.price_list.category',
            'transaction_details.price_list.service',
        ]);

        return view('member.detail', compact('user', 'transaction'));
    }
}
