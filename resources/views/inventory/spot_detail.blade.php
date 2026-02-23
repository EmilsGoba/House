@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-start mb-6">
        <div>
            <nav class="text-sm text-gray-500 mb-2">
                {{ $spot->room->name }} /
            </nav>
            <h1 class="text-3xl font-bold text-gray-900">{{ $spot->name }}</h1>
            <p class="text-gray-600">Contents of this storage unit</p>
        </div>
    </div>

    <div class="grid gap-4">
        @forelse($spot->items as $item)
            <div class="bg-white p-4 rounded-lg shadow border flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-lg">{{ $item->name }}</h3>
                    <p class="text-sm text-gray-500">
                        Status: 
                        <span class="{{ $item->status === 'lent' ? 'text-red-500 font-bold' : 'text-green-600' }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </p>
                </div>
                <div class="text-right">
                    <span class="block font-mono font-bold text-xl">{{ $item->quantity }}</span>
                    <span class="text-xs text-gray-400 uppercase">Quantity</span>
                </div>
            </div>
        @empty
            <div class="text-center py-12 bg-gray-50 rounded-lg border-2 border-dashed">
                <p class="text-gray-500">This spot is currently empty.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8 flex gap-4">
        <a href="{{ route('inventory.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Add Item
        </a>
    </div>
</div>
@endsection