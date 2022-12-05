<?php

namespace App\Http\Livewire\CreditReceivable;

use App\Models\SalesCreditSettle;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Delete extends Component
{
    use AuthorizesRequests;

    public $salesCreditSettle;
    public $showScsDeleteModal = false;

    protected $listeners = ['deleteSalesCreditSettle'];

    public function delete()
    {
        try {
            DB::transaction(function () {
                $this->salesCreditSettle->customer()->increment('current_credit_amt', $this->salesCreditSettle->amount);
                $this->salesCreditSettle->delete();
                $this->emit('reloadCreditReceivables');
                $this->showScsDeleteModal = false;
            });
        } catch (QueryException $queryException) {
            $this->showScsDeleteModal = false;
            $this->dispatchBrowserEvent('failure-notify', ['title' => "Sales Credit Payment Delete Unsuccessful", 'body' => "Cannot delete this record cause other related data exist. Please delete related data first to delete this record."]);
        } catch (\Exception $exception) {
            dd(get_class($exception));
        }
    }

    public function deleteSalesCreditSettle(SalesCreditSettle $salesCreditSettle)
    {
        $this->authorize('delete', $salesCreditSettle);

        $this->salesCreditSettle = $salesCreditSettle;
        $this->showScsDeleteModal = true;
    }

    public function render()
    {
        return view('livewire.credit-receivable.delete');
    }
}
