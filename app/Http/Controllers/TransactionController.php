<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Customer;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class TransactionController extends Controller
{
    /**
     * POS Dashboard
     */
    public function index(Request $request)
    {
        // Filter inputs
        $search = $request->search;
        $type = $request->type; // walk-in / regular / null

        // Fetch customers
        $customers = Customer::when($type && $type !== 'walk-in', function($q) use ($type) {
            $q->where('type', $type);
        })->get();

        // Fetch transactions
        $transactionsQuery = Transaction::with('customer');

        // Filter by type
        if ($type) {
            if ($type === 'walk-in') {
                $transactionsQuery->whereNull('customer_id');
            } else {
                $transactionsQuery->whereHas('customer', fn($q) => $q->where('type', $type));
            }
        }

        // Filter by customer search
        if ($search) {
            $transactionsQuery->whereHas('customer', fn($q) =>
                $q->where('name', 'like', "%$search%")
            );
        }

        $transactions = $transactionsQuery->latest()->paginate(10);

        return view('pos.index', compact('transactions', 'customers', 'search', 'type'));
    }

    /**
     * Store new transaction
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'type'        => 'required|in:walk-in,regular',
            'status'      => 'required|in:pending,ongoing,completed',
            'total'       => 'required|numeric|min:0',
        ]);

        Transaction::create($data);

        return redirect()->route('pos.index')->with('success', 'Transaction created successfully!');
    }

      public function pdfToday()
    {
        $today = Carbon::today();

        $transactions = Transaction::with('customer')
            ->whereDate('created_at', $today)
            ->latest()
            ->get();

        $totalSales = $transactions->sum('total');

        $pdf = Pdf::loadView('pos.pdf_today', compact('transactions', 'totalSales', 'today'));

        return $pdf->stream('POS_Transactions_' . $today->toDateString() . '.pdf');
    }
}
