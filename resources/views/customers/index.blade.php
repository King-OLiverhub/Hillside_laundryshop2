@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Customers</h1>

@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('customers.store') }}" class="mb-6 bg-white p-4 rounded shadow">
    @csrf
    <input type="text" name="name" placeholder="Customer name" class="border px-2 py-1 rounded" required>
    <input type="text" name="contact" placeholder="Contact number" class="border px-2 py-1 rounded">
    <select name="type" class="border px-2 py-1 rounded" required>
        <option value="walk-in">Walk-in</option>
        <option value="regular">Regular</option>
    </select>
    <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded">Add</button>
</form>

<table class="w-full bg-white rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2">Name</th>
            <th class="p-2">Contact</th>
            <th class="p-2">Type</th>
        </tr>
    </thead>
    <tbody>
        @foreach($customers as $c)
        <tr>
            <td class="p-2">{{ $c->name }}</td>
            <td class="p-2">{{ $c->contact }}</td>
            <td class="p-2">{{ ucfirst($c->type) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
