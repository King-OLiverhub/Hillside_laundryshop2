<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Inventory;
use App\Models\Expense;

class ReportController extends Controller
{
    public function sales()
    {
        $daily = Transaction::whereDate('created_at', today())->sum('total');
        $weekly = Transaction::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->sum('total');
        $monthly = Transaction::whereMonth('created_at', now()->month)->sum('total');

        $transactions = Transaction::with('customer')->latest()->paginate(10);

        return view('sales.reports', compact('daily', 'weekly', 'monthly', 'transactions'));
    }

    public function inventory()
    {
        $inventories = Inventory::all();
        $lowStock = Inventory::whereColumn('quantity', '<=', 'critical_level')->get();
        $expenses = Expense::latest()->paginate(10);

        return view('inventory.reports', compact('inventories', 'lowStock', 'expenses'));
    }
}
