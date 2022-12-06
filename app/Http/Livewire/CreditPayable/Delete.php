<?php

namespace App\Http\Livewire\CreditPayable;

use App\Models\PurchaseCreditSettle;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Delete extends Component
{
    use AuthorizesRequests;

    public $purchaseCreditSettle;
    public $showPcsDeleteModal = false;

    protected $listeners = ['deletePurchaseCreditSettle'];

    public function delete()
    {
        try {
            DB::transaction(function () {
                $this->purchaseCreditSettle->supplier()->increment('current_credit_amt', $this->purchaseCreditSettle->amount);
                $this->purchaseCreditSettle->delete();
                $this->emit('reloadCreditPayables');
                $this->showPcsDeleteModal = false;
            });
        } catch (QueryException $queryException) {
            $this->showPcsDeleteModal = false;
            $this->dispatchBrowserEvent('failure-notify', ['title' => "Purchase Credit Payment Delete Unsuccessful", 'body' => "Cannot delete this record cause other related data exist. Please delete related data first to delete this record."]);
        } catch (\Exception $exception) {
            dd(get_class($exception));
        }
    }

    public function deletePurchaseCreditSettle(PurchaseCreditSettle $purchaseCreditSettle)
    {
        $this->authorize('delete', $purchaseCreditSettle);

        $this->purchaseCreditSettle = $purchaseCreditSettle;
        $this->showPcsDeleteModal = true;
    }

    public function render()
    {
        return view('livewire.credit-payable.delete');
    }
}
