<x-modal wire:model="showSaleEditForm" size="xxl">
    @if ($invoice_no)
        <x-slot name="modalHeader">
            <h1 class="text-2xl font-semibold">
                Edit Sale
            </h1>
        </x-slot>

        <x-content-header-section>
            <div class="grid grid-cols-12 gap-x-8 gap-y-6 w-full">
                <div class="col-span-9">
                    <div class="grid grid-cols-12 gap-x-3">
                        <x-form-input-comp class="col-span-2" wire:model.defer="invoice_no" label="Invoice No" for="invoice_no"
                                           type="text" />

                        <x-form-onlydate-picker-comp wire:key="1-sale_date" class="col-span-2"
                                                     isDisabled="{{ false }}"
                                                     wire:model.lazy="sale_date"
                                                     label="Sale Date"
                                                     for="sale_date" />

                        <x-form-onlydate-picker-comp wire:key="2-due_date" class="col-span-2"
                                                     isDisabled="{{ false }}"
                                                     wire:model.lazy="due_date"
                                                     label="Due Date"
                                                     for="due_date" />

                        <x-form-select-comp class="col-span-2" wire:model="customer_id" :options="$customers" optionValue="id"
                                            isDisabled="{{ false }}"
                                            optionDisplay="customer_name" label="Customer*" for="customer_id" />

                        @if ($customer_id)
                            <div class="col-span-4 w-full">
                                <label class="block text-sm font-medium text-gray-700">Customer Credit Detail</label>
                                <div class="flex flex-col h-9 mt-1 px-2.5 text-sm">
                                    <span>
                                        <span class="text-xs font-semibold text-gray-500">Allowed Amt:
                                        </span>{{ number_format($credit_amt) }}
                                    </span>
                                    <span>
                                        <span class="text-xs font-semibold text-gray-500">Current Amt:
                                        </span>{{ number_format($current_credit_amt) }}
                                    </span>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

                <div class="col-span-3">
                    <div class="grid grid-cols-4 gap-x-3">
                        <x-form-select-comp class="col-span-2" wire:model="payment_type_id" :options="$paymentTypes" optionValue="id"
                                            isDisabled="{{ isset($customer_id) ? false : true }}"
                                            optionDisplay="payment_type_name" label="Payment Type*" for="payment_type_id" />

                        <x-form-select-comp class="col-span-2" wire:model="cash_bank_id" :options="$cashBanks" optionValue="id"
                                            isDisabled="{{ false }}"
                                            optionDisplay="cash_bank_name" label="Cash Bank*" for="cash_bank_id" />

                    </div>
                </div>
            </div>
        </x-content-header-section>

        <div x-data
             x-init="$focus.focus($refs.itemSearch)"
             x-on:focus-search.window="$focus.focus($refs.itemSearch)"
             @keydown.ctrl.enter="$wire.save()"
             class="grid grid-cols-12 gap-x-8 gap-y-6">
            <div class="col-span-9 ">
                <div class="h-[500px]  border overflow-y-auto relative rounded-md overflow-hidden shadow-md">
                    <table class="min-w-full border-separate " style="border-spacing: 0">
                        <thead class="bg-gray-50">
                            <tr class="divide-x">
                                <x-th-slim-with-align align="left">Item</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="100px">Unit</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="150px">Price</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="100px">Qty</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="150px">Amount</x-th-slim-with-align>
                                <x-th width="60px"></x-th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @foreach ($saleDetails as $index => $detail)
                                <tr
                                    class="divide-x">
                                    <x-td-slim>{{ $detail['item_name'] }}</x-td-slim>

                                    <x-td-slim-with-align align="center">
                                        {{ $detail['unit'] }}
                                    </x-td-slim-with-align>

                                    <x-td-slim-with-align align="right">
                                        {{ number_format($detail['price']) }}
                                    </x-td-slim-with-align>

                                    <x-td-centered-slim class="text-center" wire:click="showChangeQtyInput('{{ $index }}')">
                                        {{ $detail['qty'] }}
                                    </x-td-centered-slim>

                                    <x-td-slim-with-align align="right">
                                        {{ number_format($detail['qty'] * $detail['price'], 0, '.', ',') }}
                                    </x-td-slim-with-align>

                                    <x-td-slim-nopadding align="center">
                                        <button type="button"
                                                wire:click="removeFromSale('{{ $index }}')"
                                                class="enabled:hover:bg-gray-200 p-1 rounded-md">
                                            <svg class="h-5 text-gray-500 w-5" xmlns="http://www.w3.org/2000/svg"
                                                 viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd"
                                                      d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z"
                                                      clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                        <button type="button"
                                                wire:click="editSaleItem('{{ $index }}')"
                                                class="ml-3 enabled:hover:bg-gray-200 p-1 rounded-md">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                 fill="currentColor"
                                                 class="h-5 text-gray-500 w-5">
                                                <path
                                                      d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" />
                                                <path
                                                      d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0010 3H4.75A2.75 2.75 0 002 5.75v9.5A2.75 2.75 0 004.75 18h9.5A2.75 2.75 0 0017 15.25V10a.75.75 0 00-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5z" />
                                            </svg>
                                        </button>
                                    </x-td-slim-nopadding>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div
                 class="col-span-3 h-full">
                <div class="flex flex-col h-full">
                    <div class="w-full">
                        <label for="search" class="block text-sm font-medium text-gray-700 sr-only">Search</label>
                        <div class="relative rounded-md">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                     fill="currentColor"
                                     aria-hidden="true">
                                    <path fill-rule="evenodd"
                                          d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                          clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input x-ref="itemSearch" wire:model="itemSearch" type="text"
                                   @keydown.enter="$focus.focus($refs.searchedItemQty)"
                                   class="focus:ring-primary focus:border-primary block w-full pl-10 sm:text-sm border-gray-300 rounded-md"
                                   placeholder="Search items by code or name...">
                        </div>
                    </div>
                    <form wire:submit.prevent="addToSale"
                          class="border flex-1 flex flex-col justify-around px-3 py-5 rounded-md shadow-md mt-6">
                        <x-display-info-comp class="col-span-2" label="Item"
                                             displayValue="{{ isset($item) ? $item->item_name : '' }}" />
                        <x-display-info-comp class="col-span-2" label="Item Code"
                                             displayValue="{{ isset($item) ? $item->item_code : '' }}" />

                        <x-display-info-comp class="col-span-2" label="Unit"
                                             displayValue="{{ isset($item) ? $item->unit : '' }}" />

                        <x-display-info-comp class="col-span-2" label="Price"
                                             displayValue="{{ isset($item) ? $item->sales_price : '' }}" />

                        <x-form-input-with-ref-comp class="col-span-2" ref="searchedItemQty" wire:model="searchedItemQty" label="Qty"
                                                    for="searchedItemQty"
                                                    type="text" />

                        <div class="col-span-2 mt-3">
                            <button type="submit"
                                    class="bg-primary px-4 h-9 rounded-md text-white font-semibold shadow-sm border-transparent col-span-1">
                                Add Item
                            </button>
                        </div>
                    </form>
                </div>
            </div>



            <div class="col-span-9 grid grid-cols-7 space-x-3 px-3">
                <div class="col-span-1"></div>
                <x-display-info-comp class="col-span-1" label="Sub Total"
                                     displayValue="{{ number_format($sub_total, 0, '.', ',') }}" />

                <x-form-input-comp class="col-span-1" wire:model.lazy="discount" label="Discount %" for="discount"
                                   type="text" />
                <x-form-input-comp class="col-span-1" wire:model.lazy="discount_amount" label="Discount Amt %" for="discount"
                                   type="text" />

                <x-form-input-comp class="col-span-1" wire:model.lazy="tax" label="Tax %" for="tax"
                                   type="text" />

                <x-display-info-comp class="col-span-1" label="Tax Amt"
                                     displayValue="{{ number_format($tax_amount, 0, '.', ',') }}" />
                <x-display-info-comp class="col-span-1" label="Total"
                                     displayValue="{{ number_format($total, 0, '.', ',') }}" />
            </div>

            <div class="col-span-3 flex items-end px-3">
                <button type="button" @click="$wire.print().then(open)"
                        class="enabled:bg-primary w-full h-9 rounded-md text-white font-semibold shadow-sm border-transparent">
                    Print
                </button>
            </div>

            <div class="col-span-9">
                @if ($creditAmountWarning)
                    <div class="flex font-extrabold justify-end px-3 text-red-400">
                        {{ $creditAmountWarning }}
                    </div>
                @endif
            </div>
        </div>


        <x-slot name="modalAction">
            <button type="submit" wire:click="update"
                    class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md disabled:bg-gray-300 disabled:text-gray-500 enabled:text-white enabled:bg-primary enabled:hover:bg-blue-900 focus:outline-none">
                Update
            </button>
        </x-slot>
    @endif


    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div wire:key="1-delete-sale-detail">
        <div x-data="{
            showDeleteConfirmationModal: @entangle('showDeleteConfirmationModal'),
        }">
            <div
                 x-show="showDeleteConfirmationModal"
                 x-cloak
                 class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-10"></div>
            <div x-show="showDeleteConfirmationModal" x-cloak x-trap="showDeleteConfirmationModal"
                 class="absolute grid inset-0 place-items-center z-10">
                <div @click.outside="showDeleteConfirmationModal = false"
                     class="bg-white flex flex-col max-w-md rounded-lg w-full overflow-hidden">
                    <div class="bg-primary font-semibold px-4 py-3 text-white">Delete Confirmation</div>
                    @if ($showDeleteConfirmationModal)
                        <div class="flex-1 px-4 py-5 text-sm">
                            Are you sure you want to delete this item?
                            <br>
                            <div class="mt-1">
                                Item: <span class="text-red-400 font-semibold">{{ $editingItem['item_name'] }}</span>
                                <br>
                                Qty: <span class="text-red-400 font-semibold">{{ $editingItem['qty'] }}</span>
                            </div>
                        </div>
                    @endif


                    <div class="py-3 bg-gray-200 px-6">
                        <div class="flex justify-end space-x-3 bg-gray-200">
                            <button wire:click="$set('showDeleteConfirmationModal', false)" type="button"
                                    class="inline-flex items-center rounded border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none">
                                No
                            </button>
                            <button type="button" wire:click="delete"
                                    class="inline-flex items-center rounded border border-transparent bg-primary px-2.5 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none">
                                Yes
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-modal>
