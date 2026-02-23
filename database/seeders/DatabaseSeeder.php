<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\Spot;
use App\Models\Item;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $garage = Room::create(['name' => 'Garage', 'description' => 'Main storage and workshop']);
        $attic = Room::create(['name' => 'Attic', 'description' => 'Long term storage']);

        $shelfA = Spot::create([
            'room_id' => $garage->id,
            'name' => 'Shelf A (Left Wall)',
            'is_container' => true
        ]);

        $blueBin = Spot::create([
            'room_id' => $attic->id,
            'name' => 'Blue Storage Bin',
            'is_container' => true
        ]);

        Item::create([
            'spot_id' => $shelfA->id,
            'name' => 'Hammer',
            'quantity' => 1,
            'is_consumable' => false
        ]);

        Item::create([
            'spot_id' => $shelfA->id,
            'name' => 'AA Batteries',
            'quantity' => 1,
            'is_consumable' => true
        ]);

        Item::create([
            'spot_id' => $blueBin->id,
            'name' => 'Christmas Lights',
            'quantity' => 3,
            'is_consumable' => false,
            'status' => 'lent',
            'lent_to' => 'Neighbor Dave'
        ]);
    }
}
