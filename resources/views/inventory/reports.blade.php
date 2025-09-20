@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Inventory Reports</h1>

<h2 class="font-bold mb-2">Low Stock Alerts</h2>
<ul class="mb-6">
    @forelse($lowStock as $i)
        <li class="text-red-600">{{ $i->item_name }} ({{ $i->quantity }})</li>
    @empty
        <li>No low stock items.</li>
    @endforelse
</ul>

<h2 class="font-bold mb-2">Expenses</h2>
<table class="w-full bg-white rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2">Description</th>
            <th class="p-2">Amount</th>
            <th class="p-2">Date</th>
            <th class="p-2">Supplier</th>
        </tr>
    </thead>
    <tbody>
        @foreach($expenses as $e)
        <tr>
            <td class="p-2">{{ $e->description }}</td>
            <td class="p-2">₱{{ number_format($e->amount, 2) }}</td>
            <td class="p-2">{{ $e->date }}</td>
            <td class="p-2">{{ $e->supplier }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
