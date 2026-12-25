<?php

namespace App\Http\Controllers\Admin\Transaction;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;

class PrintTransactionController extends Controller
{
    /**
     * Print transaction
     */
    public function index(Transaction $transaction): View
    {
        return view('admin.print_transaction', compact('transaction'));
    }
}
