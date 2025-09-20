<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>POS Transactions - {{ $today->toDateString() }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f0f0f0; }
        h1 { text-align: center; }
        .total { margin-top: 10px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>POS Transactions - {{ $today->toDateString() }}</h1>

    <table>
        <thead>
            <tr>
                <th>Customer</th>
                <th>Type</th>
                <th>Status</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $t)
                <tr>
                    <td>{{ $t->customer->name ?? 'Walk-in' }}</td>
                    <td>{{ ucfirst($t->type) }}</td>
                    <td>{{ ucfirst($t->status) }}</td>
                    <td>₱{{ number_format($t->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="total">Total Sales Today: ₱{{ number_format($totalSales, 2) }}</p>
</body>
</html>
