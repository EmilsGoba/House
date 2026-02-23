<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Organizer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">
    <nav class="bg-indigo-700 p-4 text-white shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('inventory.index') }}" class="text-xl font-bold tracking-tight">🏠 Household Inventory</a>
            
            <div class="flex items-center space-x-6 text-sm font-medium">
                <a href="{{ route('inventory.search') }}" class="hover:text-indigo-200 transition">Search</a>
                
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center hover:text-indigo-200 transition focus:outline-none">
                        <span>Management</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl py-2 z-50 text-gray-800 border">
                        <a href="{{ route('inventory.create_room') }}" class="block px-4 py-2 hover:bg-indigo-50 hover:text-indigo-700">Add New Room</a>
                        <a href="{{ route('inventory.create_spot') }}" class="block px-4 py-2 hover:bg-indigo-50 hover:text-indigo-700">Add Storage Spot</a>
                        <div class="border-t my-1"></div>
                        <a href="{{ route('inventory.create') }}" class="block px-4 py-2 hover:bg-indigo-50 hover:text-indigo-700 font-bold">Add New Item</a>
                    </div>
                </div>

                <a href="{{ route('inventory.low_stock') }}" class="hover:text-indigo-200 transition">Low Stock</a>
                <a href="{{ route('inventory.lent_items') }}" class="hover:text-indigo-200 transition">Lent Items</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto py-8 px-4">
        @if(session('success'))
            <div class="max-w-4xl mx-auto mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-lg flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>