<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-tablet-sales-page-links />
    </x-slot:staticSidebarContent>


    <div class="min-h-[24rem]">
        <div class="grid grid-cols-5 gap-x-5">
            {{-- Left --}}
            <div class="col-span-3">
                <div class="mb-3 overflow-x-auto whitespace-nowrap flex space-x-3">
                    @foreach ($itemMains as $main)
                        <x-button-h36 wire:click="$set('selectedItemMainId', {{ $main->id }})"
                                      :isDisabled="false"
                                      @class([
                                          '',
                                          'bg-primary text-white' => $selectedItemMainId === $main->id,
                                          'bg-reserved-confirmed ' => $selectedItemMainId !== $main->id,
                                      ])
                                      :label="$main->item_main_name" />
                    @endforeach
                </div>

                <div
                     class="mb-3 grid grid-rows-[repeat(2,4.5em)] bg-gray-100 rounded-md grid-flow-col auto-cols-[5.7rem] justify-start gap-1 overflow-x-auto">
                    @foreach ($itemSubs as $sub)
                        <x-item-card-button wire:click="$set('selectedItemSubId', {{ $sub->id }})"
                                            active="{{ $selectedItemSubId == $sub->id }}"
                                            label="{{ ucwords($sub->item_sub_name) }}" />
                    @endforeach
                </div>

                @if ($items->count() > 0)
                    <div
                         class="grid grid-cols-[repeat(auto-fill,minmax(8rem,1fr))] bg-gray-100 rounded-md gap-1 sm:h-[54.2vh] xl:h-[51vh] content-start overflow-y-auto">
                        @foreach ($items as $item)
                            <x-item-card-button-with-price wire:click="addToSale({{ $item->id }})"
                                                           :active="false"
                                                           :label="ucwords($item->item_name)"
                                                           :price="$item->sales_price" />
                        @endforeach
                    </div>
                @else
                    <div class="w-full bg-gray-100 rounded-md sm:h-[54.2vh] xl:h-[51vh] flex items-center justify-center overflow-hidden">
                        No items to show for "{{ $itemSubs->where('id', $selectedItemSubId)->first()->item_sub_name }}"
                    </div>
                @endif
            </div>

            {{-- Right --}}
            <div class="col-span-2">
                <div class="mb-3">
                    <div class="grid grid-cols-2 gap-x-3">
                        <div class="col-span-1">
                            <ul class="text-gray-900 text-sm">
                                <li>
                                    <span>Date:</span>
                                    <span class="font-semibold">{{ $sale_date }}</span>
                                </li>
                                <li>
                                    <span>Inv No:</span>
                                    <span class="font-semibold">{{ $invoice_no }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-span-1 flex justify-end space-x-3">
                            <x-button-h36 wire:click="newInvoice" :isDisabled="false" class="bg-primary hover:bg-blue-900 text-white"
                                          label="New" />
                            <x-button-h36 wire:click="openInvoice" :isDisabled="false" class="bg-primary hover:bg-blue-900 text-white"
                                          label="Open" />
                            <x-button-h36 wire:click="save"
                                          :isDisabled="!$isDirty"
                                          class="enabled:bg-primary enabled:hover:bg-blue-900 enabled:text-white disabled:bg-gray-300 disabled:text-gray-500"
                                          label="Save" />


                            <button type="button"
                                    @click="$wire.print().then(open)"
                                    class="enabled:bg-primary
                                    enabled:hover:bg-blue-900 enabled:text-white disabled:bg-gray-300 disabled:text-gray-500 inline-flex
                                    items-center rounded-md border border-transparent px-4 py-2 text-sm font-medium shadow-sm
                                    focus:outline-none"
                                    {{ !isset($sale_id) || $isDirty ? 'disabled' : '' }}>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                                    <path fill-rule="evenodd"
                                          d="M5 2.75C5 1.784 5.784 1 6.75 1h6.5c.966 0 1.75.784 1.75 1.75v3.552c.377.046.752.097 1.126.153A2.212 2.212 0 0118 8.653v4.097A2.25 2.25 0 0115.75 15h-.241l.305 1.984A1.75 1.75 0 0114.084 19H5.915a1.75 1.75 0 01-1.73-2.016L4.492 15H4.25A2.25 2.25 0 012 12.75V8.653c0-1.082.775-2.034 1.874-2.198.374-.056.75-.107 1.127-.153L5 6.25v-3.5zm8.5 3.397a41.533 41.533 0 00-7 0V2.75a.25.25 0 01.25-.25h6.5a.25.25 0 01.25.25v3.397zM6.608 12.5a.25.25 0 00-.247.212l-.693 4.5a.25.25 0 00.247.288h8.17a.25.25 0 00.246-.288l-.692-4.5a.25.25 0 00-.247-.212H6.608z"
                                          clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mb-3 h-[70vh] border overflow-y-auto relative rounded-md">
                    <table class="min-w-full border-separate " style="border-spacing: 0">
                        <thead class="bg-gray-50">
                            <tr class="divide-x">
                                <x-th>Item</x-th>
                                <x-th-slim-with-align align="center" width="50px">Qty</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="50px">Price</x-th-slim-with-align>
                                <x-th-slim-with-align align="center" width="50px">Amount</x-th-slim-with-align>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @foreach ($saleDetails as $index => $detail)
                                <tr @click="$wire.set('selectedTableIndex', {{ $index }})"
                                    @class([
                                        'divide-x',
                                        'bg-primary text-white' => $this->selectedTableIndex === $index,
                                        'text-gray-900' => $this->selectedTableIndex === $index,
                                    ])>
                                    <td
                                        class="whitespace-nowrap border-b border-gray-200 pr-3 pl-4 py-4 sm:pl-6 text-sm sm:table-cell">
                                        {{ $detail['item_name'] }}
                                    </td>
                                    <td align="center" class="px-3 whitespace-nowrap border-b border-gray-200 py-2 text-sm sm:table-cell">
                                        {{ $detail['qty'] }}
                                    </td>
                                    <td align="center" class="px-3 whitespace-nowrap border-b border-gray-200 py-2 text-sm sm:table-cell">
                                        {{ $detail['price'] }}
                                    </td>
                                    <td align="right"
                                        class="pr-4 pl-3 whitespace-nowrap border-b border-gray-200 py-2 text-sm sm:table-cell">
                                        {{ $detail['amount'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-between">
                    <div class="flex items-center space-x-5">
                        <x-button-h36 wire:click="removeFromSale"
                                      :isDisabled="!isset($selectedTableIndex)"
                                      class="enabled:bg-primary enabled:hover:bg-blue-900 enabled:text-white disabled:bg-gray-300 disabled:text-gray-500"
                                      label="Remove" />

                        <span class="isolate inline-flex rounded-md shadow-sm">
                            <button type="button"
                                    {{ !isset($selectedTableIndex) ? 'disabled' : '' }}
                                    @click="$wire.decrement"
                                    class="relative inline-flex items-center rounded-l-md border border-gray-300 enabled:bg-primary disabled:bg-gray-300 enabled:text-white disabled:text-gray-500 px-3 py-2 text-sm font-medium focus:z-10 focus:outline-none">
                                <span class="sr-only">Previous</span>
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                     aria-hidden="true">
                                    <path fill-rule="evenodd" d="M4 10a.75.75 0 01.75-.75h10.5a.75.75 0 010 1.5H4.75A.75.75 0 014 10z"
                                          clip-rule="evenodd" />
                                </svg>
                            </button>

                            <button type="button"
                                    {{ !isset($selectedTableIndex) ? 'disabled' : '' }}
                                    wire:click="showQtyEditModal()"
                                    class="relative -ml-px inline-flex items-center border border-gray-300 enabled:bg-primary disabled:bg-gray-300 enabled:text-white disabled:text-gray-500 px-4 py-2 text-sm font-medium  focus:z-10  focus:outline-none">
                                Qty
                            </button>

                            <button type="button"
                                    {{ !isset($selectedTableIndex) ? 'disabled' : '' }}
                                    @click="$wire.increment"
                                    class="relative -ml-px inline-flex items-center rounded-r-md border border-gray-300 enabled:bg-primary disabled:bg-gray-300 enabled:text-white disabled:text-gray-500 px-3 py-2 text-sm font-medium focus:z-10 focus:outline-none">
                                <span class="sr-only">Next</span>
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                     aria-hidden="true">
                                    <path
                                          d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                                </svg>
                            </button>
                        </span>

                        <x-button-h36 wire:click="showPriceEditModal()"
                                      :isDisabled="!isset($selectedTableIndex)"
                                      class="enabled:bg-primary enabled:hover:bg-blue-900 enabled:text-white disabled:bg-gray-300 disabled:text-gray-500"
                                      label="Price" />
                    </div>

                    <div class="flex justify-between border rounded-md px-3 py-1.5 w-40">
                        <span>Total: </span>
                        <span>{{ number_format($total) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Item Remove Confirmation Modal --}}
    <div wire:key="1-item-remove-confirmation">
        <div x-data="{
            showItemRemoveConfirmation: @entangle('showItemRemoveConfirmation'),
        }">
            <div
                 x-show="showItemRemoveConfirmation"
                 x-cloak
                 class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-10"></div>
            <div x-show="showItemRemoveConfirmation" x-cloak x-trap="showItemRemoveConfirmation"
                 class="absolute grid inset-0 place-items-center z-10">
                <div @click.outside="showItemRemoveConfirmation = false"
                     class="bg-white flex flex-col max-w-md rounded-lg w-full overflow-hidden">
                    <div class="bg-primary font-semibold px-4 py-3 text-white">Delete Confirmation</div>
                    @if ($showItemRemoveConfirmation)
                        <div class="flex-1 px-4 py-5 text-sm">
                            Are you sure you want to delete this item from this transaction?
                            <br>
                            <span>Item: {{ $deletingItem['item_code'] . ' | ' . $deletingItem['item_name'] }}</span>
                        </div>
                    @endif


                    <div class="py-3 bg-gray-200 px-6">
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

    {{-- Invoices Modal --}}
    <div wire:key="2-load-invoices">
        <div x-data="{
            showInvoicesModal: @entangle('showInvoicesModal'),
        }">
            <div
                 x-show="showInvoicesModal"
                 x-cloak
                 class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-10"></div>
            <div x-show="showInvoicesModal" x-cloak @click.outside="$wire.set('showInvoicesModal', false)"
                 class="absolute grid inset-0 place-items-center z-10">
                <div @click.outside="showInvoicesModal = false" class="bg-white flex flex-col max-w-xl rounded-lg w-full overflow-hidden">
                    <div class="bg-primary font-semibold px-4 py-3 text-white">Open Invoices</div>
                    @if ($showInvoicesModal)
                        <div class="px-4 py-8">
                            <div class="mb-3">
                                <x-datepicker-inline-label label="Sale Date" wire:model="selectedSaleDate" />
                            </div>

                            <div class="h-60 border overflow-y-auto relative rounded-md">
                                <table class="min-w-full border-separate " style="border-spacing: 0" x-trap="showInvoicesModal">
                                    <thead class="bg-gray-50">
                                        <tr class="divide-x">
                                            <x-th width="150">Invoice No</x-th>
                                            <x-th>Customer</x-th>
                                            <x-th-slim-with-align align="center" width="50px">Total</x-th-slim-with-align>
                                            <x-th width="50px"></x-th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white">
                                        @foreach ($sales as $sale)
                                            <tr class="divide-x">
                                                <x-td>{{ $sale->invoice_no }}</x-td>
                                                <x-td>{{ $sale->customer?->customer_name }}</x-td>
                                                <x-td>{{ $sale->total }}</x-td>
                                                <x-td-slim-nopadding>
                                                    <button type="button" wire:click="loadInvoice({{ $sale->id }})"
                                                            class="inline-flex items-center rounded border border-transparent bg-primary px-2.5 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none">
                                                        Open
                                                    </button>
                                                </x-td-slim-nopadding>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    @endif


                    <div class="py-3 bg-gray-200 px-6">
                        <div class="flex justify-end space-x-3 bg-gray-200">
                            <button type="button" @click="showInvoicesModal = false"
                                    class="inline-flex items-center rounded border border-transparent bg-primary px-2.5 py-1.5 text-xs font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div wire:key="3-qty-edit-modal">
        <div x-data="{
            showQtyEditModal: @entangle('showQtyEditModal'),
        }">
            <div
                 x-show="showQtyEditModal"
                 x-cloak
                 class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-10"></div>
            <div x-show="showQtyEditModal" x-cloak
                 class="absolute grid inset-0 place-items-center z-10">
                <div @click.outside="showQtyEditModal = false"
                     class="bg-white flex flex-col max-w-xs rounded-lg w-full overflow-hidden">
                    <div class="bg-primary font-semibold px-4 py-3 text-white" x-trap="showQtyEditModal">
                        {{ isset($selectedTableIndex) ? $saleDetails[$selectedTableIndex]['item_name'] : '' }}</div>
                    @if ($showQtyEditModal)
                        <x-form-input-comp class="px-4 py-5" wire:model.defer="saleDetails.{{ $selectedTableIndex }}.qty"
                                           for="saleDetails.{{ $selectedTableIndex }}.qty" label="Edit Qty" type="number" />
                    @endif

                    <div class="py-3 bg-gray-200 px-6">
                        <div class="flex justify-end space-x-3 bg-gray-200">
                            <button wire:click="cancelUpdateQty" type="button"
                                    class="inline-flex items-center rounded border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none">
                                Cancel
                            </button>
                            <button @click="$wire.saveUpdateQty" type="button"
                                    class="inline-flex items-center rounded border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none">
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div wire:key="4-price-edit-modal">
        <div x-data="{
            showPriceEditModal: @entangle('showPriceEditModal'),
        }">
            <div
                 x-show="showPriceEditModal"
                 x-cloak
                 class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-10"></div>
            <div x-show="showPriceEditModal" x-cloak
                 class="absolute grid inset-0 place-items-center z-10">
                <div @click.outside="showPriceEditModal = false"
                     class="bg-white flex flex-col max-w-xs rounded-lg w-full overflow-hidden">
                    <div class="bg-primary font-semibold px-4 py-3 text-white" x-trap="showPriceEditModal">
                        {{ isset($selectedTableIndex) ? $saleDetails[$selectedTableIndex]['item_name'] : '' }}</div>
                    @if ($showPriceEditModal)
                        <x-form-input-comp class="px-4 py-5" wire:model.defer="saleDetails.{{ $selectedTableIndex }}.price"
                                           for="saleDetails.{{ $selectedTableIndex }}.qty" label="Edit Price" type="text" />
                    @endif


                    <div class="py-3 bg-gray-200 px-6">
                        <div class="flex justify-end space-x-3 bg-gray-200">
                            <button wire:click="cancelUpdatePrice" type="button"
                                    class="inline-flex items-center rounded border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none">
                                Cancel
                            </button>
                            <button @click="$wire.saveUpdatePrice" type="button"
                                    class="inline-flex items-center rounded border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none">
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-page-layout>
