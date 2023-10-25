<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-purchases-page-links />
    </x-slot:staticSidebarContent>

    <div
        x-data="{
            current: null,
            focusables() {
                return [...$el.querySelectorAll('.must-focus')]
            },
            firstFocusable() { return this.focusables()[0] },
            lastFocusable() { return this.focusables().slice(-1)[0] },
            nextFocusable() { return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable() },
            prevFocusable() { return this.focusables()[this.prevFocusableIndex()] || this.lastFocusable() },
            nextFocusableIndex() { return (this.focusables().indexOf(document.activeElement) + 1) % (this.focusables().length + 1) },
            prevFocusableIndex() { return Math.max(0, this.focusables().indexOf(document.activeElement)) - 1 },
            focusById(id) { return document.getElementById(id)?.focus() },
            getElmById(id) { return document.getElementById(id) }
        }" @keydown.prevent.enter.window="$wire.addNewRowToBottom().then(() => setTimeout(() => lastFocusable().focus(), 100))"
        x-init="$nextTick(() => { focusById('code_0') })">

        <x-content-header-section>
            <div class="grid grid-cols-12 gap-x-8 gap-y-6 w-full">
                <div class="col-span-2">
                    <label for="invoice_no" class="block text-sm font-medium text-gray-700">Invoice No</label>
                    <div class="mt-1">
                        <input wire:model.lazy="invoice_no" type="text" name="invoice_no"
                            id="invoice_no"
                            @click="scope = false; $focus.focus($event.target)"
                            class="shadow-sm focus:ring-primary focus:border-primary @error('invoice_no') border-red-400 @else border-gray-300 @enderror block w-full sm:text-sm  rounded-md">
                        @error('invoice_no')
                            <x-form-error-component message="{{ $message }}" />
                        @enderror
                    </div>
                </div>

                <x-form-onlydate-picker-comp wire:key="1-purchase_date" class="col-span-2"
                    isDisabled="{{ false }}"
                    wire:model.lazy="purchase_date"
                    label="Purchase Date"
                    for="purchase_date" />

                @if (app('Store')->store_type_id == 1)
                    <x-form-select-comp class="col-span-2" wire:model="supplier_id" :options="$suppliers" optionValue="id"
                        isDisabled="{{ $transactionCompleted }}"
                        optionDisplay="supplier_name" label="Supplier*" for="supplier_id" />
                @else
                    <x-display-info-comp class="col-span-2" label="Supplier"
                        displayValue="{{ $supplier_name }}" />
                @endif

                @if ($transactionCompleted)
                    <x-display-info-comp class="col-span-2" label="Due Date"
                        displayValue="{{ $due_date }}" />
                @else
                    <x-form-onlydate-picker-comp wire:key="2-due_date" class="col-span-2"
                        isDisabled="{{ false }}"
                        wire:model.lazy="due_date"
                        label="Due Date"
                        for="due_date" />
                @endif

                <x-form-select-comp class="col-span-2" wire:model="payment_type_id" :options="$paymentTypes" optionValue="id"
                    :isDisabled="false"
                    optionDisplay="payment_type_name" label="Payment Type*" for="payment_type_id" />
            </div>
        </x-content-header-section>

        <div class="grid grid-cols-12 gap-x-8 gap-y-6">
            <div class="col-span-12">
                <div class="h-[50vh] border overflow-y-auto relative rounded-md overflow-hidden shadow-md">
                    <table class="min-w-full border-separate " style="border-spacing: 0">
                        <thead class="bg-gray-50">
                            <tr class="divide-x">
                                <x-th-slim-with-align width="80px" align="right">Sr No.</x-th-slim-with-align>
                                <x-th-slim-with-align align="left">Code</x-th-slim-with-align>
                                <x-th>Item</x-th>
                                <x-th-slim-with-align align="center" width="100px">Unit</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="100px">Qty</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="150px">Price</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="150px">Amount</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="60px">
                                    <button type="button"
                                        @click="await $wire.addNewRowToBottom().then(() => setTimeout(() => lastFocusable().focus(), 100))"
                                        class="enabled:hover:bg-gray-300 bg-gray-200 p-1 rounded-md">
                                        <svg class="h-5 text-gray-500 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                                        </svg>
                                    </button>
                                </x-th-slim-with-align>
                            </tr>
                        </thead>
                        <tbody
                            class="bg-white">
                            @foreach ($purchaseDetails as $index => $detail)
                                <tr class="divide-x">
                                    <x-td-slim-nopadding align="right">{{ $loop->index + 1 }}</x-td-slim-nopadding>
                                    <x-td-input class="w-60">
                                        <x-combobox-2 wire:model="purchaseDetails.{{ $index }}.item_code"
                                            @keydown.enter.prevent.stop="() => {
                                                if ('{{ $items?->count() > 0 }}') {
                                                    $wire.addFirstItem({{ $index }}).then(() => {
                                                        setTimeout(() => close(getElmById('qty_{{ $index }}')), 100);
                                                    })
                                                }
                                            }"
                                            @keydown.prevent.up="focusById('code_{{ $index - 1 }}')"
                                            @keydown.down="() => {
                                                if ('{{ $items?->count() > 0 }}') {
                                                    show = true;
                                                    $focus.within($refs.results).first()
                                                } else {
                                                    focusById('code_{{ $index + 1 }}')
                                                }
                                            }"
                                            @keydown.prevent.left=""
                                            @keydown.prevent.right="focusById('qty_{{ $index }}')"
                                            for="code_{{ $index }}">
                                            @if ($items?->count() > 0)
                                                @foreach ($items as $item)
                                                    <x-combobox-2-item wire:key="{{ $item->id }}"
                                                        x-on:click="$wire.addItem({{ $item->id }}, {{ $index }}).then(() => {
                                                            setTimeout(() => close(getElmById('qty_{{ $index }}')), 100);
                                                        })"
                                                        x-on:keydown.enter.prevent.stop="$wire.addItem({{ $item->id }}, {{ $index }}).then(() => {
                                                            setTimeout(() => close(getElmById('qty_{{ $index }}')), 100);
                                                            })">
                                                        {{ $item->item_code }} &nbsp; | &nbsp; {{ $item->item_name }}
                                                    </x-combobox-2-item>
                                                @endforeach
                                            @else
                                                <li class="relative cursor-default select-none py-2 pl-3 pr-9 text-gray-900 hover:bg-gray-100" role="No result">
                                                    <span class="block truncate">
                                                        No result for "{{ $itemSearch }}"
                                                    </span>
                                                </li>
                                            @endif
                                        </x-combobox-2>
                                    </x-td-input>

                                    <x-td-slim-nopadding>{{ $detail['item_name'] }}</x-td-slim-nopadding>

                                    <x-td-slim-nopadding>{{ $detail['unit'] }}</x-td-slim-nopadding>

                                    <x-td-input>
                                        <input autocomplete="off" id="qty_{{ $index }}" type="text" wire:model.lazy="purchaseDetails.{{ $index }}.qty"
                                            @focus="$el.select(); current = $el"
                                            @keydown.prevent.enter.stop="focusById('price_{{ $index }}')"
                                            @keydown.prevent.up="focusById('qty_{{ $index - 1 }}')"
                                            @keydown.prevent.down="focusById('qty_{{ $index + 1 }}')"
                                            @keydown.prevent.left="focusById('code_{{ $index }}')"
                                            @keydown.prevent.right="focusById('price_{{ $index }}')"
                                            class="text-right border-none focus:ring-transparent px-4 ring-0 w-full">
                                    </x-td-input>
                                    <x-td-input>
                                        <input autocomplete="off" id="price_{{ $index }}" type="text" wire:model.lazy="purchaseDetails.{{ $index }}.price"
                                            @focus="$el.select(); current = $el"
                                            @keydown.prevent.enter.stop="await $wire.addNewRow('{{ $index }}').then(() => setTimeout(() => lastFocusable().focus(), 100))"
                                            @keydown.prevent.up="focusById('price_{{ $index - 1 }}')"
                                            @keydown.prevent.down="focusById('price_{{ $index + 1 }}')"
                                            @keydown.prevent.left="focusById('qty_{{ $index }}')"
                                            @keydown.prevent.right="focusById('disc_{{ $index }}')"
                                            class="text-right border-none focus:ring-transparent px-4 ring-0 w-full">
                                    </x-td-input>
                                    <x-td-slim-nopadding align="right">
                                        {{ !empty($detail['qty']) ? $detail['qty'] * $detail['price'] : $detail['price'] }}
                                    </x-td-slim-nopadding>

                                    <x-td-slim-nopadding align="center">
                                        <button type="button" tabindex="-1"
                                            wire:click="removeFromPurchase('{{ $index }}')"
                                            class="enabled:hover:bg-gray-200 p-1 rounded-md">
                                            <svg class="h-5 text-gray-500 w-5" xmlns="http://www.w3.org/2000/svg"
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

            <div
                @click="scope = false; $focus.focus($event.target)"
                class="col-span-12 grid grid-cols-8 space-x-3">
                <div class="col-span-2">
                    @if ($supplier_id)
                        <div class="col-span-2 w-full">
                            <label class="block text-sm font-medium text-gray-700">Supplier Credit Detail</label>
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
                <div class="flex font-extrabold h-full items-center text-red-400">
                    @if ($creditAmountWarning)
                        {{ $creditAmountWarning }}
                    @endif
                </div>

                <button type="submit"
                    @click="$wire.save().then(result => {
						if (result) {
							open(result);
							$wire.redirectToHome();
						}
					})"
                    {{ $isDirty ? '' : 'disabled' }}
                    class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md disabled:bg-gray-300 disabled:text-gray-500 enabled:text-white enabled:bg-primary enabled:hover:bg-blue-900 focus:outline-none">
                    Save
                </button>

            </div>
        </div>
    </div>
</x-page-layout>
