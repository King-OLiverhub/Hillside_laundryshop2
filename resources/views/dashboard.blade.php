@extends('layouts.app')

@section('content')
@php
    // Ensure $type is always defined
    $type = $type ?? request('type') ?? null;
@endphp

<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<!-- Filters -->
<form method="GET" class="mb-6 flex gap-2">
    <input type="date" name="start_date" value="{{ request('start_date') ?? $startDate->toDateString() }}" class="border px-2 py-1 rounded">
    <input type="date" name="end_date" value="{{ request('end_date') ?? $endDate->toDateString() }}" class="border px-2 py-1 rounded">
    <select name="type" class="border px-2 py-1 rounded">
        <option value="">All Customers</option>
        <option value="walk-in" {{ $type=='walk-in'?'selected':'' }}>Walk-in</option>
        <option value="regular" {{ $type=='regular'?'selected':'' }}>Regular</option>
    </select>
    <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded">Filter</button>
</form>

<!-- Dashboard Metrics -->
<div class="grid grid-cols-5 gap-4 mb-6">
    <div class="bg-white p-4 rounded shadow">Total Sales: ₱{{ number_format($salesToday, 2) }}</div>
    <div class="bg-white p-4 rounded shadow">Current Stock: {{ $stockCount }}</div>
    <div class="bg-white p-4 rounded shadow">Pending Orders: {{ $pendingOrders }}</div>
    <div class="bg-white p-4 rounded shadow">Walk-in Customers: {{ $walkInCount }}</div>
    <div class="bg-white p-4 rounded shadow">Regular Customers: {{ $regularCount }}</div>
</div>

<!-- Customers / Transactions Table -->
<table class="w-full bg-white rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2">Customer</th>
            <th class="p-2">Type</th>
            <th class="p-2">Total Transactions</th>
            <th class="p-2">Pending Orders</th>
        </tr>
    </thead>
    <tbody>
        @foreach($customers as $customer)
        @php
            // Transactions for this customer
            $custTransactions = $transactions->where('customer_id', $customer->id);

            // Include only this type if filter is applied
            if($type && $type !== 'walk-in') {
                $custTransactions = $custTransactions->filter(fn($t) => $t->customer?->type === $type);
            }

            $total = $custTransactions->sum('total');
            $pending = $custTransactions->where('status', 'ongoing')->count();
        @endphp
        <tr>
            <td class="p-2">{{ $customer->name }}</td>
            <td class="p-2">{{ ucfirst($customer->type) }}</td>
            <td class="p-2">₱{{ number_format($total, 2) }}</td>
            <td class="p-2">{{ $pending }}</td>
        </tr>
        @endforeach

        <!-- Show walk-in transactions without customer -->
        @if($type === 'walk-in' || !$type)
            @foreach($transactions->whereNull('customer_id') as $walkIn)
            <tr>
                <td class="p-2">Walk-in</td>
                <td class="p-2">Walk-in</td>
                <td class="p-2">₱{{ number_format($walkIn->total, 2) }}</td>
                <td class="p-2">{{ $walkIn->status === 'ongoing' ? 1 : 0 }}</td>
            </tr>
            @endforeach
        @endif
    </tbody>
</table>
@endsection
