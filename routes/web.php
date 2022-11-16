<?php

use App\Http\Livewire\LiveCustomerIndex;
use App\Http\Livewire\LiveItemCategoryIndex;
use App\Http\Livewire\LiveItemIndex;
use App\Http\Livewire\LivePurchaseCreate;
use App\Http\Livewire\LivePurchaseEdit;
use App\Http\Livewire\LivePurchaseIndex;
use App\Http\Livewire\LiveItemPriceIndex;
use App\Http\Livewire\LiveSaleCreate;
use App\Http\Livewire\LiveSaleEdit;
use App\Http\Livewire\LiveSaleIndex;
use App\Http\Livewire\LiveSalesDetailReport;
use App\Http\Livewire\LiveSalesSummaryReport;
use App\Http\Livewire\LiveUserView;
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
    Route::get('/sale/{sale}/edit', LiveSaleEdit::class)->name('home.edit');


    Route::get('/purchase', LivePurchaseIndex::class)->name('purchase.index');
    Route::get('/purchase/create', LivePurchaseCreate::class)->name('purchase.create');
    Route::get('/purchase/{purchase}/edit', LivePurchaseEdit::class)->name('purchase.edit');

    Route::get('/items', LiveItemIndex::class)->name('item.index');
    Route::get('/items/categories', LiveItemCategoryIndex::class)->name('item.category.index');
    Route::get('/items/prices', LiveItemPriceIndex::class)->name('item.price.index');

    Route::get('/customers', LiveCustomerIndex::class)->name('customer.index');

    Route::get('/reports/sales-details', LiveSalesDetailReport::class)->name('report.sales-detail');
    Route::get('/reports/sales-summary', LiveSalesSummaryReport::class)->name('report.sales-summary');

    Route::get('/users', LiveUserView::class)->name('users');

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
    // for testing
});

require __DIR__.'/auth.php';
