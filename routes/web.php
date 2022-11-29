<?php

use App\Http\Livewire\Customer;
use App\Http\Livewire\Expense;
use App\Http\Livewire\ExpenseType;
use App\Http\Livewire\ItemMain;
use App\Http\Livewire\Item;
use App\Http\Livewire\Purchase;
use App\Http\Livewire\ItemPrice;
use App\Http\Livewire\Report;
use App\Http\Livewire\Sale;
use App\Http\Livewire\StockOut;
use App\Http\Livewire\TabletSale;
use App\Http\Livewire\User;
use App\Models\Expense as ModelsExpense;
use App\Models\ExpenseType as ExtModel;
use App\Models\Purchase as ModelPurchase;
use App\Models\SaleDetail;
use Illuminate\Support\Facades\DB;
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

    Route::get('/users', User\Index::class)->name('users');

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

    return ModelPurchase::select('id', 'invoice_no', 'supplier_id', DB::raw('
    	case
    	  when payment_type_id = 1 then total
    	  else 0
    	end as cash,
    	case
    	  when payment_type_id = 2 then total
    	  else 0
    	end as credit,
    	total as total_amount
	'))
    ->with('supplier:id,supplier_name')
    ->get();

    // 	"SELECT purchases.id, invoice_no, suppliers.supplier_name as supplier, purchase_date,
    // 	case
    // 	  when payment_type_id = 1 then total
    // 	  else 0
    // 	end as 'cash',
    // 	case
    // 	  when payment_type_id = 2 then total
    // 	  else 0
    // 	end as 'credit',
    // 	total as 'total_amount'
    //   from
    // 	purchases
    // 	left join suppliers on suppliers.id = purchases.supplier_id
    // 	where convert(purchase_date, date) >= '$this->dateFrom'
    // 	and convert(purchase_date, date) <= '$this->dateTo'

    return ExtModel::with(['expenses' => function ($query) {
        $query->select('id', 'expense_type_id', 'price', 'qty', DB::raw('price * qty as amount'))
        ->whereDate('expense_date', '>=', '2022-11-28')
        ->whereDate('expense_date', '<=', '2022-11-29');
    }])
    ->get();

    return ModelsExpense::first();

    return ExtModel::select('id', 'expense_type_name')
    // ->with('expenses:id,expense_date,expense_type_id,description,price,qty,amount')
    ->with('expenses')
    ->whereHas('expenses', function ($query) {
        $query->whereDate('expense_date', '>=', '2022-11-28')
        ->whereDate('expense_date', '<=', '2022-11-29');
    }, '>=', 0)->get();


    // return ExpenseModel::with('expenseType:id,expense_type_name')
    // ->select('*', DB::raw('price * qty as amount'))
    // ->whereDate('expense_date', '>=', '2022-11-28')
    // ->whereDate('expense_date', '<=', '2022-11-29')
    // ->get()
    // ->groupBy(function ($expense) {
    //     return $expense->expenseType->expense_type_name;
    // });

    $search = '';
    return SaleDetail::with(['item', 'sale'])
    ->select('item_id', DB::raw('sum(price * qty) as total_sale, sum(qty) as total_qty'))
    ->when(strlen($search) > 1 ? $search : false, function ($query) {
        $query->whereHas('item', function ($query) {
            $query->where('item_code', 'like', '%' . $this->search . '%')
            ->orWhere('item_name', 'like', '%' . $this->search . '%');
        });
    })
    ->whereHas('sale', function ($query) {
        $query->where('sale_date', '>=', '2022-11-17')
        ->where('sale_date', '<=', '2022-11-18');
    })
    ->groupBy('item_id')
    ->get();
});

require __DIR__.'/auth.php';
