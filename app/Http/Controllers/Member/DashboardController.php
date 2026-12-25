<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Method to show member dashboard view
     */
    public function index(): View
    {
        $user = Auth::user();

        if (! $user) {
            abort(403);
        }

        $latestTransactions = Transaction::with('status')->where('member_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->orderBy('status_id', 'asc')
            ->limit(10)
            ->get();

        return view('member.index', compact('user', 'latestTransactions'));
    }
}
