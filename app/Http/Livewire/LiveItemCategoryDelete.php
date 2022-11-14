<?php

namespace App\Http\Livewire;

use App\Models\ItemCategory;
use App\Models\ItemMain;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LiveItemCategoryDelete extends Component
{
    use AuthorizesRequests;

    public $category;
    public $showItemCategoryDeleteModal = false;

    protected $listeners = ['deleteItemMain'];

    public function delete()
    {
        try {
            $this->category->delete();
            $this->emit('itemMainDeleted', $this->category->id);
            $this->showItemCategoryDeleteModal = false;
        } catch (QueryException $queryException) {
            $this->showItemCategoryDeleteModal = false;
            $this->dispatchBrowserEvent('failure-notify', ['title' => "Item Category Delete Unsuccessful", 'body' => "Cannot delete category cause other related data exist. Please delete related data first to delete this category."]);
        } catch (\Exception $exception) {
            dd(get_class($exception));
        }
    }

    public function deleteItemMain(ItemMain $itemMain)
    {
        // $this->authorize('delete', $item);

        $this->category = $itemMain;
        $this->showItemCategoryDeleteModal = true;
    }
}
