<x-modal wire:model="showStoreUpdateForm" size="md2">
    @if ($showStoreUpdateForm)
        <x-slot name="modalHeader">
            <h1 class="text-2xl font-semibold">
                Edit Store
            </h1>
        </x-slot>

        <form wire:submit.prevent="update" class="space-y-4">
            <div class="grid grid-cols-1 gap-x-6">
                <div class="space-y-8 sm:space-y-5">
                    <div class="space-y-6 sm:space-y-1">
                        <div class="grid gap-y-6 gap-x-4 grid-cols-6">

                            <x-form-input-comp class="col-span-3" wire:model.defer="store.store_name" label="Store Name"
                                               for="store.store_name"
                                               type="text" />

                            <x-form-input-comp class="col-span-3" wire:model.defer="store.phone" label="Phone"
                                               for="store.phone"
                                               type="text" />

                            <x-form-input-comp class="col-span-3" wire:model.defer="store.email" label="Email"
                                               for="store.email"
                                               type="email" />

                            <x-inline-checkbox-with-label class="col-span-3 mt-8" wire:model="store.is_visible" for="overDueOnly" :isDisabled="false" value="1"
                                              label="Show Store Details" />


                            <x-form-textarea-comp class="col-span-6" wire:model.defer="store.address" label="Address" for="store.address"
                                                  rows="3"
                                                  type="text" />

                        </div>
                    </div>
                </div>
            </div>
        </form>

        <x-slot name="modalAction">
            <button type="submit" wire:click="update"
                    class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                Update
            </button>
        </x-slot>
    @endif
</x-modal>
