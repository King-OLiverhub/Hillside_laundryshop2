@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Sales Reports</h1>

<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-4 rounded shadow">Today: ₱{{ number_format($daily,2) }}</div>
    <div class="bg-white p-4 rounded shadow">This Week: ₱{{ number_format($weekly,2) }}</div>
    <div class="bg-white p-4 rounded shadow">This Month: ₱{{ number_format($monthly,2) }}</div>
</div>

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
        @foreach($transactions as $t)
        <tr>
            <td class="p-2">{{ $t->customer->name ?? 'Walk-in' }}</td>
            <td class="p-2">{{ ucfirst($t->type) }}</td>
            <td class="p-2">{{ ucfirst($t->status) }}</td>
            <td class="p-2">₱{{ number_format($t->total, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
