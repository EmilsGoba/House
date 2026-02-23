@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Low Stock Dashboard</h1>
            <p class="text-gray-500 text-sm">Items marked as consumables that are nearly empty or out of stock.</p>
        </div>
        <div class="flex flex-col items-end">
            <span class="bg-red-100 text-red-800 text-sm font-bold px-3 py-1 rounded-full">
                {{ $items->count() }} Urgent Alerts
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg border border-green-200 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-4">
        @forelse($items as $item)
            <div class="bg-white border rounded-xl shadow-sm p-5 flex flex-col md:flex-row justify-between items-center gap-4 transition hover:shadow-md">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <h3 class="font-bold text-lg text-gray-800">{{ $item->name }}</h3>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $item->quantity == 0 ? 'bg-red-100 text-red-600' : 'bg-orange-100 text-orange-600' }}">
                            {{ $item->quantity == 0 ? 'Out of Stock' : 'Low Stock' }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 flex items-center">
                        <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <strong>{{ $item->spot->room->name }}</strong> 
                        <span class="mx-1">/</span> 
                        {{ $item->spot->name }}
                    </p>
                </div>

                <div class="flex items-center gap-8">
                    <div class="text-center">
                        <span class="block text-3xl font-mono font-bold {{ $item->quantity == 0 ? 'text-red-600' : 'text-orange-600' }}">
                            {{ $item->quantity }}
                        </span>
                        <span class="text-[10px] uppercase text-gray-400 font-bold tracking-wider">In Stock</span>
                    </div>

                    <div class="flex flex-col gap-2">
                        <form action="{{ route('inventory.quantity.update', $item->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="change" value="10">
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition shadow-sm">
                                Restock (+10)
                            </button>
                        </form>
                        <a href="{{ route('inventory.search', ['query' => $item->name]) }}" class="text-center text-xs text-blue-600 hover:underline">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-16 bg-white rounded-xl border-2 border-dashed border-gray-200">
                <div class="bg-green-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900">All stocked up!</h3>
                <p class="text-gray-500">None of your consumable items are currently low on stock.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection