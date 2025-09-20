@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Inventory</h1>

@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('inventory.store') }}" class="mb-6 bg-white p-4 rounded shadow">
    @csrf
    <input type="text" name="item_name" placeholder="Item name" class="border px-2 py-1 rounded" required>
    <input type="number" name="quantity" placeholder="Quantity" class="border px-2 py-1 rounded" required>
    <input type="number" name="critical_level" placeholder="Critical Level" class="border px-2 py-1 rounded" required>
    <input type="text" name="supplier" placeholder="Supplier" class="border px-2 py-1 rounded">
    <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded">Add</button>
</form>

<table class="w-full bg-white rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2">Item</th>
            <th class="p-2">Qty</th>
            <th class="p-2">Critical</th>
            <th class="p-2">Supplier</th>
        </tr>
    </thead>
    <tbody>
        @foreach($inventories as $i)
        <tr>
            <td class="p-2">{{ $i->item_name }}</td>
            <td class="p-2">{{ $i->quantity }}</td>
            <td class="p-2">{{ $i->critical_level }}</td>
            <td class="p-2">{{ $i->supplier }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
