<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LaundryShop Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-blue-900 text-white min-h-screen flex flex-col">
        <div class="p-4 text-2xl font-bold border-b border-blue-700">
            Hillside LaundryShop
        </div>

        <nav class="p-4 space-y-2 flex-1">
    <a href="{{ route('dashboard') }}" class="block p-2 rounded hover:bg-blue-700">🏠 Dashboard</a>
    <a href="{{ route('pos.index') }}" class="block p-2 rounded hover:bg-blue-700">🧾 Point of Sales</a>
    <a href="{{ route('inventory.index') }}" class="block p-2 rounded hover:bg-blue-700">📦 Inventory</a>
    <a href="{{ route('customers.index') }}" class="block p-2 rounded hover:bg-blue-700">👥 Customers</a>
    <a href="{{ route('sales.reports') }}" class="block p-2 rounded hover:bg-blue-700">📊 Sales Reports</a>
    <a href="{{ route('inventory.reports') }}" class="block p-2 rounded hover:bg-blue-700">📈 Inventory Reports</a>
    @if(Auth::user()->role === 'admin')
        <a href="#" class="block p-2 rounded hover:bg-blue-700">⚙️ Settings</a>
    @endif
    <a href="#" class="block p-2 rounded hover:bg-blue-700">❓ Help</a>
</nav>


        <!-- User Info + Logout -->
        <div class="p-4 border-t border-blue-700">
            <p class="text-sm">Logged in as:</p>
            <p class="font-bold">{{ Auth::user()->name }} ({{ Auth::user()->role }})</p>

            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="w-full bg-red-600 py-1 rounded hover:bg-red-700">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6">
        @yield('content')
    </main>
</body>
</html>
