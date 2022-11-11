<?php

use App\Http\Livewire\LiveCustomerIndex;
use App\Http\Livewire\LiveItemCategoryIndex;
use App\Http\Livewire\LiveItemIndex;
use App\Http\Livewire\LiveSaleEntry;
use App\Models\ItemCategory;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware('auth')->group(function () {
    Route::get('/', LiveSaleEntry::class)->name('home');


    Route::get('/items', LiveItemIndex::class)->name('item.index');
    Route::get('/items/categories', LiveItemCategoryIndex::class)->name('item.category.index');

    Route::get('/customers', LiveCustomerIndex::class)->name('customer.index');
});

Route::get('/test', function () {
    return auth()->user()->store_id;
    return ItemCategory::select('id', 'item_category_name')->withCount('items')->get();
});

require __DIR__.'/auth.php';
