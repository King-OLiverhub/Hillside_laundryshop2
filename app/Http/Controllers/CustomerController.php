<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = Customer::when($request->search, fn($q) =>
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('contact', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(10);

        return view('customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'contact' => 'nullable|string|max:20',
            'type' => 'required|in:walk-in,regular',
        ]);

        Customer::create($data);

        return back()->with('success', 'Customer added!');
    }
}
