@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Point of Sales</h1>

<!-- Filtering -->
<form method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" placeholder="Search customer..." value="{{ $search ?? '' }}"
           class="px-3 py-2 border rounded">
    <select name="type" class="px-3 py-2 border rounded">
        <option value="">All</option>
        <option value="walk-in" {{ ($type ?? '')=='walk-in'?'selected':'' }}>Walk-in</option>
        <option value="regular" {{ ($type ?? '')=='regular'?'selected':'' }}>Regular</option>
    </select>
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Filter</button>
</form>

<!-- Add New Transaction -->
<form method="POST" action="{{ route('pos.store') }}" class="mb-4 bg-white p-4 rounded shadow">
    @csrf
    <select name="customer_id" class="border px-2 py-1 rounded mb-2">
        <option value="">Walk-in</option>
        @foreach($customers as $customer)
            <option value="{{ $customer->id }}">{{ $customer->name }} ({{ ucfirst($customer->type) }})</option>
        @endforeach
    </select>
    <select name="type" class="border px-2 py-1 rounded mb-2" required>
        <option value="walk-in">Walk-in</option>
        <option value="regular">Regular</option>
    </select>
    <select name="status" class="border px-2 py-1 rounded mb-2" required>
        <option value="pending">Pending</option>
        <option value="ongoing">Ongoing</option>
        <option value="completed">Completed</option>
    </select>
    <input type="number" name="total" placeholder="Total amount" class="border px-2 py-1 rounded mb-2" required>
    <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded">Add Transaction</button>
</form>

<!-- Generate PDF for Today -->
<a href="{{ route('pos.pdf.today') }}" target="_blank" class="mb-4 inline-block bg-green-600 text-white px-4 py-2 rounded">
    📄 Generate PDF for Today
</a>

<!-- POS Table -->
<table class="w-full bg-white rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2">Customer</th>
            <th class="p-2">Type</th>
            <th class="p-2">Status</th>
            <th class="p-2">Total</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transactions as $t)
            <tr>
                <td class="p-2">{{ $t->customer->name ?? 'Walk-in' }}</td>
                <td class="p-2">{{ ucfirst($t->type) }}</td>
                <td class="p-2">{{ ucfirst($t->status) }}</td>
                <td class="p-2">₱{{ number_format($t->total, 2) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="p-2 text-center">No transactions found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<!-- Pagination -->
<div class="mt-4">
    {{ $transactions->links() }}
</div>
@endsection
