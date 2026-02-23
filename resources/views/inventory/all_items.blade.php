@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">All Inventory</h1>
            <p class="text-gray-600">Complete list of all items in the system</p>
        </div>
        <a href="{{ route('inventory.create') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-indigo-700 transition">
            + Add New Item
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Item Name</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Location</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-center">Quantity</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($items as $item)
                <tr class="hover:bg-gray-50 transition cursor-pointer" onclick="window.location='{{ route('spot.show', $item->spot_id) }}'">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">{{ $item->name }}</div>
                        @if($item->is_consumable)
                            <span class="text-[10px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full uppercase font-black">Consumable</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 italic">
                        {{ $item->spot->room->name }} <span class="mx-1 text-gray-300">/</span> {{ $item->spot->name }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="font-mono font-bold text-lg {{ $item->quantity <= 1 ? 'text-red-600' : 'text-gray-800' }}">
                            {{ $item->quantity }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($item->status === 'lent')
                            <span class="px-3 py-1 text-xs font-bold rounded-full bg-orange-100 text-orange-700 border border-orange-200">
                                Lent to {{ $item->lent_to }}
                            </span>
                        @else
                            <span class="px-3 py-1 text-xs font-bold rounded-full bg-green-100 text-green-700 border border-green-200">
                                In Stock
                            </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection