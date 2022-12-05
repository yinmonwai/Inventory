<x-modal wire:model="showSalesCreditSettleCreateForm" size="md">
    @if ($showSalesCreditSettleCreateForm)
        <x-slot name="modalHeader">
            <h1 class="text-2xl font-semibold">
                Sales Credit Payment
            </h1>
        </x-slot>

        <form x-data wire:submit.prevent="create" @keydown.enter="$wire.create()" class="space-y-4">
            <div class="grid grid-cols-1 gap-x-6">
                <div class="space-y-8 sm:space-y-5">
                    <div class="space-y-6 sm:space-y-1">
                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">

                            <x-combobox class="col-span-3" wire:model="customerSearch" for="items" label="Select a Customer">
                                @foreach ($customers as $customer)
                                    <li wire:key="{{ $customer->id }}"
                                        @click='$wire.setSupplier({{ $customer->id }}).then(show = false)'
                                        class="relative cursor-default hover:text-white hover:bg-primary select-none py-2 pl-3 pr-9 text-gray-900"
                                        role="customer" tabindex="-1">
                                        <span class="block truncate">{{ $customer->customer_name }}</span>
                                    </li>
                                @endforeach
                            </x-combobox>


                            <x-display-info-comp class="col-span-3" label="Current Credit Amount"
                                                 :displayValue="$current_credit_amt ?: ''" />

                            <x-form-onlydate-picker-comp class="col-span-3" label="Date*" wire:model="scs.payment_date"
                                                         for="scs.payment_date" />

                            <x-form-input-comp class="col-span-3" wire:model.defer="scs.amount"
                                               label="Amount*"
                                               for="scs.amount"
                                               type="number" />

                            <x-form-input-comp class="col-span-6" wire:model.defer="scs.remark"
                                               label="Remark"
                                               for="scs.remark"
                                               type="text" />

                        </div>
                    </div>
                </div>
            </div>
        </form>

        <x-slot name="modalAction">
            <button type="submit" wire:click="create"
                    class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                Create
            </button>
        </x-slot>
    @endif
</x-modal>
