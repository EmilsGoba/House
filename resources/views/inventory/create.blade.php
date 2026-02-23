@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6">Store New Item</h1>

    <form action="{{ route('inventory.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Item Name</label>
            <input type="text" name="name" class="w-full p-2 border rounded" placeholder="e.g. First Aid Kit" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Placement (Room & Spot)</label>
            <select name="spot_id" class="w-full p-2 border rounded" required>
                <option value="">-- Select a Location --</option>
                @foreach($rooms as $room)
                    <optgroup label="{{ $room->name }}">
                        @foreach($room->spots as $spot)
                            <option value="{{ $spot->id }}">{{ $spot->name }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>

        <div class="flex gap-4 mb-4">
            <div class="w-1/2">
                <label class="block text-gray-700 font-bold mb-2">Quantity</label>
                <input type="number" name="quantity" value="1" min="0" class="w-full p-2 border rounded">
            </div>
            <div class="w-1/2 flex items-center mt-6">
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_consumable" value="1" class="form-checkbox h-5 w-5 text-blue-600">
                    <span class="ml-2 text-gray-700">Consumable?</span>
                </label>
            </div>
        </div>

        <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded hover:bg-green-700 transition">
            Save Item to Inventory
        </button>
    </form>
</div>
@endsection