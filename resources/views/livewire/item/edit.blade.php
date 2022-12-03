<x-modal wire:model="showItemEditForm" size="lg">
    @if ($item_id)
        <x-slot name="modalHeader">
            <h1 class="text-2xl font-semibold">
                Edit {{ $item_name }}
            </h1>
        </x-slot>

        <form wire:submit.prevent="update" class="space-y-4">
            <div class="grid grid-cols-1 gap-x-6">
                <div class="space-y-8 sm:space-y-5">
                    <div class="space-y-6 sm:space-y-1">
                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-8">
                            <x-form-select-comp class="col-span-2" label="Category*" wire:model="selectedItemMainId"
                                                :options="$itemCategories" for="selectedItemMainId" optionValue="id"
                                                optionDisplay="item_main_name" />

                            <x-form-select-comp class="col-span-2" label="Subcategory*" wire:model="item_sub_id"
                                                :options="$itemSubcategories" for="item_sub_id" optionValue="id"
                                                optionDisplay="item_sub_name" />

                            <div class="col-span-4"></div>

                            <x-form-input-with-description-comp class="col-span-2" wire:model.defer="item_code"
                                                                label="Item Code*" for="item_code" description="Must be unique."
                                                                type="text" />
                            <x-form-input-comp class="col-span-4" wire:model.defer="item_name" label="Item Name*"
                                               for="item_name" type="text" />

                            <x-form-input-comp class="col-span-2" wire:model.defer="unit" label="Unit"
                                               for="item.unit" type="text" />

                            <x-form-input-comp class="col-span-2" wire:model.defer="opening_qty" label="Opening Qty"
                                               for="opening_qty" type="number" />

                            <x-form-input-comp class="col-span-2" wire:model.defer="reorder" label="Reorder"
                                               for="reorder" type="number" />

                            <x-form-input-comp class="col-span-2" wire:model.defer="sales_price"
                                               label="Sales Price" for="sales_price" type="number" />

                            <x-form-input-comp class="col-span-2" wire:model.defer="purchase_price"
                                               label="Purchase Price" for="purchase_price" type="number" />
                        </div>
                    </div>
                </div>
            </div>
            <x-slot name="modalAction">
                <button type="submit" wire:click="update"
                        class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    Update
                </button>
            </x-slot>
        </form>
    @endif
</x-modal>
