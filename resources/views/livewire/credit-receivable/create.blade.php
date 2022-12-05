<x-modal wire:model="showReceivableCreditSettleForm" size="md">
    @if ($customer)
        <x-slot name="modalHeader">
            <h1 class="text-2xl font-semibold">
                Settle Credit Receivable
            </h1>

            {{-- <h2 class="font-semibold">
                Customer: {{ $customer->customer_name }}
            </h2> --}}
        </x-slot>

        <form x-data wire:submit.prevent="create" @keydown.enter="$wire.create()" class="space-y-4">
            <div class="grid grid-cols-1 gap-x-6">
                <div class="space-y-8 sm:space-y-5">
                    <div class="space-y-6 sm:space-y-1">
                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">

                            <div class="col-span-6">
                                <ul>
                                    <li>Customer: {{ $customer->customer_name }}</li>
                                </ul>
                            </div>

                            <x-form-onlydate-picker-comp class="col-span-3" label="Date*" wire:model="scs.payment_date"
                                                         for="scs.payment_date" />

                            <x-form-input-comp class="col-span-3" wire:model.defer="scs.amount"
                                               label="Amount*"
                                               for="scs.amount"
                                               type="number" />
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
