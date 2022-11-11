<x-modal wire:model="showItemCreateForm" size="md">
    @if ($item)
        <x-slot name="modalHeader">
            <h1 class="text-2xl font-semibold">
                Add an Item
            </h1>
        </x-slot>

        <form wire:submit.prevent="create" class="space-y-4">
            <div class="grid grid-cols-1 gap-x-6">
                <div class="space-y-8 sm:space-y-5">
                    <div class="space-y-6 sm:space-y-1">
                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-8">
                            <x-form-select-comp class="col-span-4" label="Category*" wire:model="item.item_category_id"
                                                :options="$itemCategories"
                                                for="item.item_category_id"
                                                optionValue="id" optionDisplay="item_category_name" />

                            <x-form-input-comp class="col-span-4" wire:model.defer="item.item_name"
                                               label="Item Name*"
                                               for="item.item_name"
                                               type="text" />

                            <x-form-input-with-description-comp class="col-span-4" wire:model.defer="item.item_code"
                                                                label="Item Code*"
                                                                for="item.item_code"
                                                                description="Must be unique."
                                                                type="text" />

                            <x-form-input-comp class="col-span-2" wire:model.defer="item.unit"
                                               label="Unit*"
                                               for="item.unit"
                                               type="text" />

                            <x-form-input-comp class="col-span-2" wire:model.defer="item.reorder"
                                               label="Reorder*"
                                               for="item.reorder"
                                               type="number" />
                        </div>
                    </div>
                </div>
            </div>
            <x-slot name="modalAction">
                <button type="submit" wire:click="create"
                        class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    Create
                </button>
            </x-slot>
        </form>
    @endif
</x-modal>
