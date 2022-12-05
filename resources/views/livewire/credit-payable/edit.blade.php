<x-modal wire:model="showPurchaseCreditSettleEditForm" size="md">
    @if ($showPurchaseCreditSettleEditForm)
        <x-slot name="modalHeader">
            <h1 class="text-2xl font-semibold">
                Edit Purchase Credit Payment
            </h1>
        </x-slot>

        <form x-data wire:submit.prevent="update" @keydown.enter="$wire.update()" class="space-y-4">
            <div class="grid grid-cols-1 gap-x-6">
                <div class="space-y-8 sm:space-y-5">
                    <div class="space-y-6 sm:space-y-1">
                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">

                            <x-combobox class="col-span-3" wire:model="supplierSearch" for="items" label="Select a Supplier">
                                @foreach ($suppliers as $supplier)
                                    <li wire:key="{{ $supplier->id }}"
                                        @click='$wire.setSupplier({{ $supplier->id }}).then(show = false)'
                                        class="relative cursor-default hover:text-white hover:bg-primary select-none py-2 pl-3 pr-9 text-gray-900"
                                        role="supplier" tabindex="-1">
                                        <span class="block truncate">{{ $supplier->supplier_name }}</span>
                                    </li>
                                @endforeach
                            </x-combobox>


                            <x-display-info-comp class="col-span-3" label="Current Credit Amount"
                                                 :displayValue="$current_credit_amt ?: ''" />

                            <x-form-onlydate-picker-comp class="col-span-3" label="Date*" wire:model="payment_date"
                                                         for="payment_date" />

                            <x-form-input-comp class="col-span-3" wire:model.defer="amount"
                                               label="Amount*"
                                               for="amount"
                                               type="number" />

                            <x-form-input-comp class="col-span-6" wire:model.defer="remark"
                                               label="Remark"
                                               for="remark"
                                               type="text" />

                        </div>
                    </div>
                </div>
            </div>
        </form>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <x-slot name="modalAction">
            <button type="submit" wire:click="update"
                    class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                Update
            </button>
        </x-slot>
    @endif
</x-modal>
