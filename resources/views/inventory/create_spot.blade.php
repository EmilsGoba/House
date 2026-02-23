@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    <h1 class="text-2xl font-bold mb-6 text-indigo-700">Add a Storage Spot</h1>
    
    <form action="{{ route('inventory.store_spot') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-bold text-gray-700 mb-2">Room</label>
            <select name="room_id" id="room_select" required class="w-full p-3 border rounded-xl outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">-- Select Room --</option>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}">{{ $room->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-bold text-gray-700 mb-2">Inside of (Optional)</label>
            <select name="parent_id" id="parent_select" class="w-full p-3 border rounded-xl outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">-- No Parent (Top Level) --</option>
                @foreach($all_spots as $s)
                    <option value="{{ $s->id }}" data-room-id="{{ $s->room_id }}">{{ $s->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-bold text-gray-700 mb-2">Spot Name</label>
            <input type="text" name="name" placeholder="e.g. Cabinet A, Blue Bin" required class="w-full p-3 border rounded-xl outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div class="mb-6">
            <label class="inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_container" value="1" class="h-5 w-5 text-indigo-600">
                <span class="ml-2 text-sm text-gray-700">This is a container</span>
            </label>
        </div>

        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-xl hover:bg-indigo-700 transition">
            Save Spot
        </button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const roomSelect = document.getElementById('room_select');
    const parentSelect = document.getElementById('parent_select');
    const parentOptions = Array.from(parentSelect.options);

    roomSelect.addEventListener('change', function () {
        const selectedRoomId = this.value;

        parentSelect.innerHTML = '';

        parentOptions.forEach(option => {
            if (option.value === "" || option.getAttribute('data-room-id') === selectedRoomId) {
                parentSelect.appendChild(option);
            }
        });
        
        parentSelect.value = "";
    });
});
</script>
@endsection