<?php

use App\Http\Livewire\LiveCustomerIndex;
use App\Http\Livewire\LiveItemCategoryIndex;
use App\Http\Livewire\LiveItemIndex;
use App\Http\Livewire\LiveSaleCreate;
use App\Http\Livewire\LiveSaleEntry;
use App\Http\Livewire\LiveSaleIndex;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemMain;
use App\Models\MainItemCategory;
use Illuminate\Broadcasting\Broadcasters\AblyBroadcaster;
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
    Route::get('/', LiveSaleIndex::class)->name('home');
    Route::get('/sale/create', LiveSaleCreate::class)->name('home.create');


    Route::get('/items', LiveItemIndex::class)->name('item.index');
    Route::get('/items/categories', LiveItemCategoryIndex::class)->name('item.category.index');

    Route::get('/customers', LiveCustomerIndex::class)->name('customer.index');

    Route::get('/download/{file}', function ($file) {
        $path = storage_path("app/$file");

        if (file_exists($path)) {
            return response()->file($path)->deleteFileAfterSend();
        } else {
            abort(404);
        }
    })->name('pdf');
});

Route::get('/test', function () {
    $itemMains = ItemMain::select('id', 'item_main_name')
    ->with(['itemSubs' => function ($query) {
        $query->select('id', 'item_main_id', 'item_sub_name')
        ->withCount('items');
    }])->get();

    foreach ($itemMains as $itemMain) {
        $itemMain->items_count = $itemMain->itemSubs->sum('items_count');
    }

    return $itemMains;

    return MainItemCategory::select('id', 'main_item_category_name')->withCount('itemCategories')->get();
    return Item::whereIn('item_category_id', [1,2])->get();



    $mainCategories = MainItemCategory::select('id', 'main_item_category_name')
    ->with(['itemCategories' => function ($query) {
        $query->select('id', 'main_item_category_id', 'item_category_name')
        ->withCount('items');
    }])->get();

    foreach ($mainCategories as $mc) {
        $mc->item_count = $mc->itemCategories->sum('items_count');
    }

    return $mainCategories;




    return Item::whereHas('itemCategories', function ($query) {
        $query->whereIn('item_categories.id', [3]);
    })->with('itemCategories:id,parent_id')->get();


    $itemCategories = ItemCategory::whereNull('parent_id')
    ->with(['itemSubCategory' => function ($query) {
        $query->withCount('items');
    }])->get();

    foreach ($itemCategories as $parent) {
        $parent->item_count = $parent->itemSubCategory->sum('items_count');
    }

    return $itemCategories;
    return auth()->user()->store_id;
    return ItemCategory::select('id', 'item_category_name')->withCount('items')->get();
});

require __DIR__.'/auth.php';
