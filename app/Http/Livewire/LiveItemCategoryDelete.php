<?php

namespace App\Http\Livewire;

use App\Models\ItemCategory;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LiveItemCategoryDelete extends Component
{
    use AuthorizesRequests;

    public $category;
    public $showItemCategoryDeleteModal = false;

    protected $listeners = ['deleteItemCategory'];

    public function delete()
    {
        try {
            $this->category->delete();
            $this->emit('itemCategoryDeleted');
            $this->showItemCategoryDeleteModal = false;
        } catch (QueryException $queryException) {
            $this->showItemCategoryDeleteModal = false;
            $this->dispatchBrowserEvent('failure-notify', ['title' => "Item Category Delete Unsuccessful", 'body' => "Cannot delete category cause other related data exist. Please delete related data first to delete this category."]);
        } catch (\Exception $exception) {
            dd(get_class($exception));
        }
    }

    public function deleteItemCategory(ItemCategory $itemCategory)
    {
        // $this->authorize('delete', $item);

        $this->category = $itemCategory;
        $this->showItemCategoryDeleteModal = true;
    }

    public function render()
    {
        return view('livewire.live-item-category-delete');
    }
}
