@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">Inventory Search</h1>
        <p class="text-gray-500 mt-1">Locate items and manage their current status.</p>
    </div>

    <form action="{{ route('inventory.search') }}" method="GET" class="mb-10 flex gap-2">
        <input type="text" name="query" value="{{ request('query') }}" placeholder="Search for items (e.g., Passport, Drill, Tent)..." 
               class="w-full p-4 rounded-xl border-gray-200 shadow-sm focus:ring-2 focus:ring-indigo-500 outline-none border">
        <button type="submit" class="bg-indigo-600 text-white px-8 py-4 rounded-xl font-bold hover:bg-indigo-700 transition">
            Search
        </button>
    </form>

    <div class="grid gap-6">
        @forelse($items as $item)
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <h2 class="text-xl font-bold text-gray-800">{{ $item->name }}</h2>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $item->status === 'lent' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }}">
                            {{ $item->status }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500">
                        📍 <strong>{{ $item->spot->room->name }}</strong> 
                        <span class="mx-1">→</span> 
                        {{ $item->spot->name }}
                    </p>
                </div>

                <div class="mt-4 md:mt-0 flex items-center gap-4">
                    @if($item->status === 'available')
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="bg-indigo-50 text-indigo-700 px-4 py-2 rounded-lg font-bold text-sm hover:bg-indigo-100 transition">
                                Lend Item
                            </button>

                            <div v-if="open" x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-64 bg-white border shadow-xl rounded-xl p-4 z-50">
                                <form action="{{ route('inventory.lent', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <div class="mb-3">
                                        <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">Borrower Name</label>
                                        <input type="text" name="lent_to" required class="w-full p-2 border rounded text-sm">
                                    </div>
                                    <div class="mb-3">
                                        <label class="block text-[10px] font-bold uppercase text-gray-400 mb-1">Return Date</label>
                                        <input type="date" name="return_date" class="w-full p-2 border rounded text-sm">
                                    </div>
                                    <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg text-sm font-bold">Confirm Loan</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="text-right">
                            <p class="text-xs text-red-500 font-bold uppercase">Lent to {{ $item->lent_to }}</p>
                            <form action="{{ route('inventory.return', $item->id) }}" method="POST" class="mt-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs text-indigo-600 underline font-medium">Mark as Returned</button>
                            </form>
                        </div>
                    @endif
                    
                    <a href="{{ route('spot.show', $item->spot_id) }}" class="p-2 text-gray-400 hover:text-indigo-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
        @empty
            <div class="text-center py-20 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
                <p class="text-gray-400">Search for an item to find its location.</p>
            </div>
        @endforelse
    </div>
</div>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection