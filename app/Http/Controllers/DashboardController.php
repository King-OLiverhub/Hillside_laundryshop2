<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Inventory;
use App\Models\Customer;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ----------------------
        // Filter Inputs
        // ----------------------
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::today();
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : Carbon::today();
        $type = $request->type; // walk-in / regular / null

        // ----------------------
        // Customers
        // ----------------------
        $customers = Customer::all();

        // ----------------------
        // Filter Transactions by date
        // ----------------------
        $transactionsQuery = Transaction::whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()]);

        // Filter by type
        if ($type) {
            if ($type === 'walk-in') {
                $transactionsQuery->whereNull('customer_id');
            } else {
                $transactionsQuery->whereHas('customer', fn($q) => $q->where('type', $type));
            }
        }

        $transactions = $transactionsQuery->get();

        // ----------------------
        // Metrics
        // ----------------------
        $salesToday = $transactions->sum('total');
        $stockCount = Inventory::sum('quantity');
        $pendingOrders = $transactions->where('status', 'ongoing')->count();
        $regularCount = Customer::where('type', 'regular')->count();
        $walkInCount = Customer::where('type', 'walk-in')->count();

        return view('dashboard', compact(
            'salesToday',
            'stockCount',
            'pendingOrders',
            'regularCount',
            'walkInCount',
            'transactions',
            'customers',
            'startDate',
            'endDate',
            'type'
        ));
    }
}
