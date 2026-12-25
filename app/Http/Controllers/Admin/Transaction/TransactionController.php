<?php

namespace App\Http\Controllers\Admin\Transaction;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\PriceList;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Status;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserVoucher;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display all transaction histories
     */
    public function index(Request $request): View
    {
        $currentMonth = $request->input('month', date('m'));
        $currentYear = $request->input('year', date('Y'));

        $user = Auth::user();

        $ongoingTransactions = Transaction::with('member')->whereYear('created_at', '=', $currentYear)
            ->whereMonth('created_at', '=', $currentMonth)
            ->where('service_type_id', 1)
            ->where('finish_date', null)
            ->orderBy('created_at', 'desc')
            ->get();

        $ongoingPriorityTransactions = Transaction::with('member')->whereYear('created_at', '=', $currentYear)
            ->whereMonth('created_at', '=', $currentMonth)
            ->where('service_type_id', 2)
            ->where('finish_date', null)
            ->orderBy('created_at', 'desc')
            ->get();

        $finishedTransactions = Transaction::with('member')->whereYear('created_at', '=', $currentYear)
            ->whereMonth('created_at', '=', $currentMonth)
            ->where('finish_date', '!=', null)
            ->orderBy('created_at', 'desc')
            ->get();

        $status = Status::all();
        $years = Transaction::selectRaw('YEAR(created_at) as Tahun')->distinct()->get();

        return view('admin.transactions_history', compact(
            'user',
            'status',
            'years',
            'currentYear',
            'currentMonth',
            'ongoingTransactions',
            'ongoingPriorityTransactions',
            'finishedTransactions'
        ));
    }

    /**
     * Function to show admin input transaction view
     */
    public function create(Request $request): View
    {
        $user = Auth::user();
        $items = Item::all();
        $categories = Category::all();
        $services = Service::all();
        $serviceTypes = ServiceType::all();

        // Check if there is an active transaction in session
        if ($request->session()->has('transaction') && $request->session()->has('memberIdTransaction')) {
            $sessionTransaction = $request->session()->get('transaction');

            $memberIdSessionTransaction = $request->session()->get('memberIdTransaction');

            // Get user's voucher
            $vouchers = UserVoucher::where([
                'user_id' => $memberIdSessionTransaction,
                'used' => 0,
            ])->get();

            // Sum total price
            $totalPrice = 0;
            foreach ($sessionTransaction as &$transaction) {
                $totalPrice += $transaction['subTotal'];
            }

            return view('admin.transaction_input', compact(
                'user',
                'items',
                'categories',
                'services',
                'serviceTypes',
                'sessionTransaction',
                'memberIdSessionTransaction',
                'totalPrice',
                'vouchers',
            ));
        }

        return view('admin.transaction_input', compact(
            'user',
            'items',
            'categories',
            'services',
            'serviceTypes',
        ));
    }

    /**
     * Store transaction to database
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'payment-amount' => ['required', 'integer'],
            'service-type' => ['required', 'integer', 'exists:service_types,id'],
            'voucher' => ['nullable', 'integer'],
        ]);

        $user = Auth::user();

        if (! $user) {
            abort(403);
        }

        $memberId = $request->session()->get('memberIdTransaction');
        $sessionTransaction = $request->session()->get('transaction');

        if (blank($sessionTransaction)) {
            return redirect()->route('admin.transactions.create')
                ->with('error', 'Belum ada transaksi');
        }

        // Hitung total harga
        $totalPrice = array_sum(array_column($sessionTransaction, 'subTotal'));

        // Cek apakah ada voucher yang digunakan
        $userVoucher = null;
        $discount = 0;
        if ($request->integer('voucher') !== 0) {
            $userVoucher = UserVoucher::with('voucher')
                ->where('user_id', $memberId)
                ->where('used', 0)
                ->findOrFail($request->integer('voucher'));

            $discount = $userVoucher->voucher->discount_value;
            $totalPrice = max(0, $totalPrice - $discount);
        }

        // Tambahkan harga dengan biaya tipe servis
        $cost = ServiceType::findOrFail($request->integer('service-type'))->cost;
        $totalPrice += $cost;

        // Check if payment < total
        if ($request->input('payment-amount') < $totalPrice) {
            return redirect()->route('admin.transactions.create')
                ->with('error', 'Pembayaran kurang');
        }

        $transaction = DB::transaction(function () use ($request, $user, $memberId, $sessionTransaction, $userVoucher, $discount, $cost, $totalPrice) {
            $userVoucher?->update(['used' => 1]);

            $transaction = Transaction::create([
                'status_id' => 1,
                'member_id' => $memberId,
                'admin_id' => $user->id,
                'discount' => $discount,
                'total' => $totalPrice,
                'service_type_id' => $request->input('service-type'),
                'service_cost' => $cost,
                'payment_amount' => $request->input('payment-amount'),
            ]);

            foreach ($sessionTransaction as $trs) {
                $price = PriceList::where([
                    'item_id' => $trs['itemId'],
                    'category_id' => $trs['categoryId'],
                    'service_id' => $trs['serviceId'],
                ])->firstOrFail();

                $transaction->transaction_details()->create([
                    'price_list_id' => $price->id,
                    'quantity' => $trs['quantity'],
                    'price' => $price->price,
                    'sub_total' => $trs['subTotal'],
                ]);
            }

            User::where('id', $memberId)->firstOrFail()->increment('point');

            return $transaction;
        });

        $request->session()->forget(['transaction', 'memberIdTransaction']);

        return redirect()->route('admin.transactions.create')
            ->with('success', 'Transaksi berhasil disimpan')
            ->with('id_trs', $transaction->id);
    }

    /**
     * Return transaction data by id
     */
    public function show(Transaction $transaction): JsonResponse
    {
        $transaction = $transaction->load([
            'transaction_details',
            'transaction_details.price_list',
            'transaction_details.price_list.item',
            'transaction_details.price_list.service',
            'transaction_details.price_list.category',
            'service_type',
        ]);

        return response()->json($transaction);
    }

    /**
     * Change transaction status
     */
    public function update(Transaction $transaction, Request $request): JsonResponse
    {
        $currentDate = null;
        // Jika status 3 maka artinya sudah selesai, set tgl menjadi tgl selesai
        if ($request->input('val') == 3) {
            $currentDate = date('Y-m-d H:i:s');
        }

        $transaction->status_id = $request->input('val', 2);
        $transaction->finish_date = $currentDate;
        $transaction->save();

        return response()->json();
    }
}
