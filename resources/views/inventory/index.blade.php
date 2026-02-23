@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-indigo-600 p-6 rounded-2xl text-white shadow-lg">
            <h3 class="text-indigo-100 text-sm font-semibold uppercase tracking-wider">Total Items</h3>
            <p class="text-4xl font-bold my-2">{{ $stats['total_items'] }}</p>
            <a href="{{ route('inventory.all_items') }}" class="inline-block mt-2 text-sm bg-indigo-500 hover:bg-indigo-400 px-3 py-1 rounded-lg transition">
                View All
            </a>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Low Stock</h3>
            <p class="text-4xl font-bold my-2 text-red-600">{{ $stats['low_stock'] }}</p>
            <a href="{{ route('inventory.low_stock') }}" class="text-indigo-600 text-sm font-bold hover:underline">Check list →</a>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Lent Out</h3>
            <p class="text-4xl font-bold my-2 text-orange-500">{{ $stats['lent_out'] }}</p>
            <a href="{{ route('inventory.lent_items') }}" class="text-indigo-600 text-sm font-bold hover:underline">See who has what →</a>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Rooms</h3>
            <p class="text-4xl font-bold my-2 text-gray-800">{{ $stats['total_rooms'] }}</p>
            <a href="{{ route('inventory.create_room') }}" class="text-indigo-600 text-sm font-bold hover:underline">+ Add New</a>
        </div>
    </div>

    <div class="mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Recently Added</h2>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Item</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Location</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600">Qty</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($recent_items as $item)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $item->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $item->spot->room->name }} > {{ $item->spot->name }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="bg-gray-100 px-2 py-1 rounded text-xs font-bold">{{ $item->quantity }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection