<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $inventories = Inventory::when($request->search, fn($q) =>
                $q->where('item_name', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(10);

        return view('inventory.index', compact('inventories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'critical_level' => 'required|integer|min:0',
            'supplier' => 'nullable|string|max:255',
        ]);

        Inventory::create($data);

        return back()->with('success', 'Inventory item added!');
    }
}
