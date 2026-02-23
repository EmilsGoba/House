<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Room;
use App\Models\Spot;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $stats = [
            'total_items' => Item::count(),
            'low_stock'   => Item::where('is_consumable', true)->where('quantity', '<=', 1)->count(),
            'lent_out'    => Item::where('status', 'lent')->count(),
            'total_rooms' => Room::count(),
        ];

        $recent_items = Item::with('spot.room')->latest()->take(5)->get();

        return view('inventory.index', compact('stats', 'recent_items'));
    }

    public function allItems()
    {
        $items = Item::with('spot.room')->get();
        return view('inventory.all_items', compact('items'));
    }

    public function createRoom()
    {
        return view('inventory.create_room');
    }

    public function storeRoom(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Room::create($validated);

        return redirect()->route('inventory.create_spot');
    }

    public function createSpot()
    {
        $rooms = Room::all();
        $all_spots = Spot::with('room')->get();
        return view('inventory.create_spot', compact('rooms', 'all_spots'));
    }

    public function storeSpot(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'parent_id' => 'nullable|exists:spots,id',
            'name' => 'required|string|max:255',
            'is_container' => 'boolean',
        ]);

        Spot::create($validated);

        return redirect()->route('inventory.index');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        $items = Item::with('spot.parent', 'spot.room')
            ->where('name', 'like', "%{$query}%")
            ->get();

        return view('inventory.results', compact('items'));
    }

    public function lowStock()
    {
        $items = Item::with('spot.room')
            ->where('is_consumable', true)
            ->where('quantity', '<=', 1)
            ->get();

        return view('inventory.low_stock', compact('items'));
    }

    public function lentItems()
    {
        $items = Item::with('spot.room')
            ->where('status', 'lent')
            ->orderBy('return_date', 'asc')
            ->get();

        return view('inventory.lent_items', compact('items'));
    }

    public function create()
    {
        $rooms = Room::with('spots')->get();
        return view('inventory.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'spot_id' => 'required|exists:spots,id',
            'quantity' => 'required|integer|min:0',
            'is_consumable' => 'boolean',
        ]);

        Item::create($validated);

        return redirect()->route('inventory.index');
    }

    public function markAsLent(Request $request, $id)
    {
        $item = Item::findOrFail($id);
        
        $item->update([
            'status' => 'lent',
            'lent_to' => $request->input('lent_to'),
            'return_date' => $request->input('return_date'),
        ]);

        return back();
    }

    public function markAsReturned($id)
    {
        $item = Item::findOrFail($id);
        
        $item->update([
            'status' => 'available',
            'lent_to' => null,
            'return_date' => null,
        ]);

        return back();
    }

    public function updateQuantity(Request $request, $id)
    {
        $item = Item::findOrFail($id);
        $item->increment('quantity', $request->input('change', 1));

        return back();
    }

    public function showSpot($id)
    {
        $spot = Spot::with('items', 'room', 'parent', 'children')->findOrFail($id);
        return view('inventory.spot_detail', compact('spot'));
    }
}