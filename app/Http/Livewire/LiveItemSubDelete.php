<?php

namespace App\Http\Livewire;

use App\Models\ItemSub;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LiveItemSubDelete extends Component
{
    use AuthorizesRequests;

    public $category;
    public $showItemCategoryDeleteModal = false;

    protected $listeners = ['deleteItemSub'];

    public function delete()
    {
        try {
            $this->category->delete();
            $this->emit('itemSubDeleted');
            $this->showItemCategoryDeleteModal = false;
        } catch (QueryException $queryException) {
            $this->showItemCategoryDeleteModal = false;
            $this->dispatchBrowserEvent('failure-notify', ['title' => "Item Category Delete Unsuccessful", 'body' => "Cannot delete category cause other related data exist. Please delete related data first to delete this category."]);
        } catch (\Exception $exception) {
            dd(get_class($exception));
        }
    }

    public function deleteItemSub(ItemSub $itemSub)
    {
        // $this->authorize('delete', $item);

        $this->category = $itemSub;
        $this->showItemCategoryDeleteModal = true;
    }
}
