<?php

use App\Http\Controllers\InventoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InventoryController::class, 'index'])->name('inventory.index');

Route::get('/rooms/create', [InventoryController::class, 'createRoom'])->name('inventory.create_room');
Route::post('/rooms', [InventoryController::class, 'storeRoom'])->name('inventory.store_room');

Route::get('/spots/create', [InventoryController::class, 'createSpot'])->name('inventory.create_spot');
Route::post('/spots', [InventoryController::class, 'storeSpot'])->name('inventory.store_spot');

Route::get('/search', [InventoryController::class, 'search'])->name('inventory.search');
Route::get('/low-stock', [InventoryController::class, 'lowStock'])->name('inventory.low_stock');
Route::get('/lent-items', [InventoryController::class, 'lentItems'])->name('inventory.lent_items');
Route::get('/items/all', [InventoryController::class, 'allItems'])->name('inventory.all_items');

Route::get('/items/create', [InventoryController::class, 'create'])->name('inventory.create');
Route::post('/items', [InventoryController::class, 'store'])->name('inventory.store');

Route::patch('/items/{id}/lent', [InventoryController::class, 'markAsLent'])->name('inventory.lent');
Route::patch('/items/{id}/return', [InventoryController::class, 'markAsReturned'])->name('inventory.return');
Route::patch('/items/{id}/quantity', [InventoryController::class, 'updateQuantity'])->name('inventory.quantity.update');

Route::get('/spot/{id}', [InventoryController::class, 'showSpot'])->name('spot.show');