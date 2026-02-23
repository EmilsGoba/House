@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
    <h1 class="text-2xl font-bold mb-6">Add a New Room</h1>
    <form action="{{ route('inventory.store_room') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-bold text-gray-700 mb-2">Room Name</label>
            <input type="text" name="name" placeholder="e.g., Garage, Basement, Attic" required 
                   class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>
        <div class="mb-6">
            <label class="block text-sm font-bold text-gray-700 mb-2">Description (Optional)</label>
            <textarea name="description" class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none"></textarea>
        </div>
        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-xl hover:bg-indigo-700 transition">
            Save Room
        </button>
    </form>
</div>
@endsection