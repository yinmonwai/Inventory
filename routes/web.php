<?php

use App\Http\Livewire\Customer;
use App\Http\Livewire\Expense;
use App\Http\Livewire\ExpenseType;
use App\Http\Livewire\ItemMain;
use App\Http\Livewire\Item;
use App\Http\Livewire\Purchase;
use App\Http\Livewire\ItemPrice;
use App\Http\Livewire\Report;
use App\Http\Livewire\RolePermission;
use App\Http\Livewire\Sale;
use App\Http\Livewire\StockOut;
use App\Http\Livewire\TabletSale;
use App\Http\Livewire\User;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', Sale\Index::class)->name('home');
    Route::get('/sale/create', Sale\Create::class)->name('home.create');
    Route::get('/sale/{sale}/edit', Sale\Edit::class)->name('home.edit');
    Route::get('/tablet/sale/create', TabletSale\Create::class)->name('tablet.sale.create');

    Route::get('/purchase', Purchase\Index::class)->name('purchase.index');
    Route::get('/purchase/create', Purchase\Create::class)->name('purchase.create');
    Route::get('/purchase/{purchase}/edit', Purchase\Edit::class)->name('purchase.edit');

    Route::get('/items', Item\Index::class)->name('item.index');
    Route::get('/items/categories', ItemMain\Index::class)->name('item.category.index');
    Route::get('/items/prices', ItemPrice\Index::class)->name('item.price.index');

    Route::get('/customers', Customer\Index::class)->name('customer.index');

    Route::get('/expenses', Expense\Index::class)->name('expense.index');
    Route::get('/expenses/types', ExpenseType\Index::class)->name('expense.type.index');

    Route::get('/stockouts', StockOut\Index::class)->name('stockout.index');

    Route::get('/reports/sales-details', Report\SalesDetail::class)->name('report.sales-detail');
    Route::get('/reports/sales-summary', Report\SalesSummary::class)->name('report.sales-summary');
    Route::get('/reports/purchase-details', Report\PurchaseDetail::class)->name('report.purchase-detail');
    Route::get('/reports/purchase-summary', Report\PurchaseSummary::class)->name('report.purchase-summary');
    Route::get('/reports/expense-by-type', Report\ExpenseByType::class)->name('report.expense-by-type');
    Route::get('/reports/expense-detail', Report\ExpenseDetail::class)->name('report.expense-detail');
    Route::get('/reports/expense-summary', Report\ExpenseSummary::class)->name('report.expense-summary');
    Route::get('/reports/profit-summary', Report\ProfitSummary::class)->name('report.profit-summary');

    Route::get('/users', User\Index::class)->name('user.index');
    Route::get('/users/roles-and-permission', RolePermission\Index::class)->name('user.role-permission.index');

    Route::get('/download/{file}', function ($file) {
        $path = storage_path("app/$file");

        if (file_exists($path)) {
            return response()->file($path)->deleteFileAfterSend();
        } else {
            abort(404);
        }
    })->name('download');
});

Route::get('/test', function () {
    // for testing
});

require __DIR__.'/auth.php';
