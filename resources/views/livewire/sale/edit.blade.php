<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-sales-page-links />
    </x-slot:staticSidebarContent>

    <div
        x-data="{
            focusables() {
                    return [...$el.querySelectorAll('.must-focus')]
                },
                firstFocusable() { return this.focusables()[0] },
                lastFocusable() { return this.focusables().slice(-1)[0] },
                nextFocusable() { return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable() },
                prevFocusable() { return this.focusables()[this.prevFocusableIndex()] || this.lastFocusable() },
                nextFocusableIndex() { return (this.focusables().indexOf(document.activeElement) + 1) % (this.focusables().length + 1) },
                prevFocusableIndex() { return Math.max(0, this.focusables().indexOf(document.activeElement)) - 1 },
        }">

        <x-content-header-section>
            <div class="grid w-full grid-cols-12 gap-x-8 gap-y-6">
                <x-display-info-comp class="col-span-2" label="Invoice No"
                    displayValue="{{ isset($invoice_no) ? $invoice_no : '' }}" />

                <x-form-onlydate-picker-comp wire:key="1-sale_date" class="col-span-2"
                    isDisabled="{{ false }}"
                    wire:model.lazy="sale_date"
                    label="Sale Date"
                    for="sale_date" />

                <x-form-select-comp class="col-span-2" wire:model="customer_id" :options="$customers" optionValue="id"
                    isDisabled="{{ false }}"
                    optionDisplay="customer_name" label="Customer*" for="customer_id" />

                <x-form-onlydate-picker-comp wire:key="2-due_date" class="col-span-2"
                    isDisabled="{{ false }}"
                    wire:model.lazy="due_date"
                    label="Due Date"
                    for="due_date" />

                <x-form-select-comp class="col-span-2" wire:model="payment_type_id" :options="$paymentTypes" optionValue="id"
                    isDisabled="{{ isset($customer_id) ? false : true }}"
                    optionDisplay="payment_type_name" label="Payment Type*" for="payment_type_id" />

                <div class="col-span-2">
                    <label for="print" class="block text-sm font-medium text-gray-700" style="visibility: hidden">Print</label>
                    <div class="mt-1">
                        <button {{ $isDirty ? 'disabled' : '' }} type="button" @click="$wire.print().then(open)"
                            class="inline-flex h-full w-full justify-center rounded-md border border-transparent px-4 py-2 text-sm font-medium shadow-sm focus:outline-none enabled:bg-primary enabled:text-white enabled:hover:bg-blue-900 disabled:bg-gray-300 disabled:text-gray-500">
                            Print
                        </button>
                    </div>
                </div>
            </div>
        </x-content-header-section>

        <div class="grid grid-cols-12 gap-x-8 gap-y-6">
            <div class="col-span-12">
                <div class="relative h-[50vh] overflow-hidden overflow-y-auto rounded-md border shadow-md">
                    <table class="min-w-full border-separate" style="border-spacing: 0">
                        <thead class="bg-gray-50">
                            <tr class="divide-x">
                                <x-th-slim-with-align align="left">Code</x-th-slim-with-align>
                                <x-th>Item</x-th>
                                <x-th-slim-with-align align="center" width="100px">Unit</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="100px">Qty</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="150px">Price</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="150px">Amount</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="150px">Discount</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="60px">
                                    <button type="button"
                                        tabindex="-1"
                                        x-on:click="$wire.addNewRowToBottom().then(() => setTimeout(() => lastFocusable().focus(), 100))"
                                        class="rounded-md bg-gray-200 p-1 enabled:hover:bg-gray-300">
                                        <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path
                                                d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                                        </svg>
                                    </button>
                                </x-th-slim-with-align>
                            </tr>
                        </thead>
                        <tbody
                            class="bg-white">
                            @foreach ($saleDetails as $index => $detail)
                                <tr class="divide-x" x-data>
                                    <x-td-input class="w-60">
                                        <div class="relative">
                                            <input type="text" wire:model="saleDetails.{{ $index }}.item_code"
                                                {{-- {{ $detail['item_id'] ? 'disabled' : '' }} --}}
                                                x-ref="codeInput"
                                                {{-- x-trap.noreturn="scope" --}}
                                                @click="scope = true"
                                                @focus="$el.select()"
                                                @keydown.enter="$wire.addFirstItem().then(result => result ? $focus.focus($refs.qtyInput) : '')"
                                                placeholder="Item code or name..."
                                                class="w-full border-none px-4 ring-0 focus:ring-transparent">
                                            @if ($items && $editingIndex == $index)
                                                <div
                                                    class="absolute inset-x-0 z-10 max-h-56 overflow-y-auto rounded-md border bg-white py-2">
                                                    <ul>
                                                        @if ($items)
                                                            @foreach ($items as $item)
                                                                <li class="cursor-pointer px-3 py-2 hover:bg-gray-100"
                                                                    @click="$wire.addItem('{{ $item->id }}').then($focus.focus($refs.priceInput))">
                                                                    {{ $item->item_code }} &nbsp; | &nbsp; {{ $item->item_name }}</li>
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </div>
                                            @endif
                                        </div>

                                    </x-td-input>
                                    <x-td>
                                        {{ $detail['item_name'] }}
                                    </x-td>
                                    <x-td-slim>
                                        {{ $detail['unit'] }}
                                    </x-td-slim>
                                    <x-td-input>
                                        <input x-ref="qtyInput" type="text" wire:model.lazy="saleDetails.{{ $index }}.qty"
                                            onfocus="this.select()"
                                            @keydown.enter="scope ? $focus.focus($refs.priceInput) : scope = true"
                                            @click="scope = false; $focus.focus($event.target)"
                                            class="w-full border-none px-4 text-right ring-0 focus:ring-transparent">
                                    </x-td-input>
                                    <x-td-input>
                                        <input x-ref="priceInput" type="text" wire:model.lazy="saleDetails.{{ $index }}.price"
                                            onfocus="this.select()"
                                            @keydown.enter="scope ? $focus.focus($refs.discInput) : scope = true"
                                            @click="scope = false; $focus.focus($event.target)"
                                            class="w-full border-none px-4 text-right ring-0 focus:ring-transparent">
                                    </x-td-input>
                                    <x-td-slim-with-align align="right">
                                        {{ !empty($detail['qty']) ? $detail['qty'] * $detail['price'] : $detail['price'] }}
                                    </x-td-slim-with-align>

                                    <x-td-input>
                                        <input x-ref="discInput" type="text"
                                            wire:model.lazy="saleDetails.{{ $index }}.discount_amount"
                                            onfocus="this.select()"
                                            @keydown.enter="scope ? $wire.addNewRow('{{ $index }}').then(result => result ? '' : $focus.focus($refs.codeInput)) : scope = true"
                                            @click="scope = false; $focus.focus($event.target)"
                                            class="w-full border-none px-4 text-right ring-0 focus:ring-transparent">
                                    </x-td-input>

                                    <x-td-slim-nopadding align="center">
                                        <button type="button"
                                            wire:click="removeFromSale('{{ $index }}')"
                                            class="rounded-md p-1 enabled:hover:bg-gray-200">
                                            <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd"
                                                    d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </x-td-slim-nopadding>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div @click="scope = false; $focus.focus($event.target)"
                class="col-span-12 grid grid-cols-8 space-x-3">
                <div class="col-span-2">
                    @if ($customer_id)
                        <div class="col-span-2 w-full">
                            <label class="block text-sm font-medium text-gray-700">Customer Credit Detail</label>
                            <div class="mt-1 flex h-9 flex-col px-2.5 text-sm">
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

                <x-display-info-comp class="col-span-1" label="Sub Total"
                    displayValue="{{ number_format($sub_total, 0, '.', ',') }}" />

                <x-form-input-comp class="col-span-1" wire:model.lazy="discount_amount" label="Discount Amount" for="discount"
                    type="text" />

                <x-form-input-comp class="col-span-1" wire:model.lazy="tax" label="Tax %" for="tax"
                    type="text" />

                <x-display-info-comp class="col-span-1" label="Tax Amount"
                    displayValue="{{ number_format($tax_amount, 0, '.', ',') }}" />
                <x-display-info-comp class="col-span-1" label="Total"
                    displayValue="{{ number_format($total, 0, '.', ',') }}" />

                <x-form-input-with-disable-comp class="col-span-1" wire:model.lazy="payment" label="Payment" for="payment"
                    isDisabled="{{ $payment_type_id == 2 ? '' : 'disabled' }}"
                    type="text" />
            </div>

            <div class="col-span-12 flex justify-between">
                <div class="flex h-full items-center font-extrabold text-red-400">
                    @if ($creditAmountWarning)
                        {{ $creditAmountWarning }}
                    @endif
                </div>

                <button type="submit" wire:click="update"
                    {{ $isDirty ? '' : 'disabled' }}
                    class="ml-3 inline-flex justify-center rounded-md border border-transparent px-4 py-2 text-sm font-medium shadow-sm focus:outline-none enabled:bg-primary enabled:text-white enabled:hover:bg-blue-900 disabled:bg-gray-300 disabled:text-gray-500">
                    Update
                </button>

            </div>
        </div>
    </div>

    {{-- Item Delete Confirmation Modal --}}
    <div wire:key="1-item-remove-confirmation">
        <div x-data="{
            showItemRemoveConfirmation: @entangle('showItemRemoveConfirmation'),
        }">
            <div
                x-show="showItemRemoveConfirmation"
                x-cloak
                @click.outside="$wire.doNotDeleteItem()"
                class="fixed inset-0 z-10 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            <div x-show="showItemRemoveConfirmation" x-cloak x-trap="showItemRemoveConfirmation"
                class="absolute inset-0 z-10 grid place-items-center">
                <div @click.outside="showItemRemoveConfirmation = false"
                    class="flex w-full max-w-md flex-col overflow-hidden rounded-lg bg-white">
                    <div class="bg-primary px-4 py-3 font-semibold text-white">Delete Confirmation</div>
                    @if ($showItemRemoveConfirmation)
                        <div class="flex-1 px-4 py-5 text-sm">
                            Are you sure you want to delete this item from this transaction?
                            <br>
                            <span>Item: {{ $deletingItem['item_code'] . ' | ' . $deletingItem['item_name'] }}</span>
                        </div>
                    @endif


                    <div class="bg-gray-200 px-6 py-3">
                        <div class="flex justify-end space-x-3 bg-gray-200">
                            <button wire:click="doNotDeleteItem" type="button"
                                class="inline-flex items-center rounded border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none">
                                No
                            </button>
                            <button type="button" wire:click="deleteItem"
                                class="inline-flex items-center rounded border border-transparent bg-primary px-2.5 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none">
                                Yes
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-page-layout>
