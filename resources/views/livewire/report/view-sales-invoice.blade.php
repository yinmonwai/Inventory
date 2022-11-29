<div
     x-data="{
         show: @entangle('showViewInvoiceModal'),
         message: '',
         success: false,
         setSuccessMessage(message) {
             this.success = true
             this.message = message
         },
         setErrorMessage(message) {
             this.success = false
             this.message = message
         },
     }"
     x-init="$watch('show', () => {
         message = '';
         success = false;
     })"
     @keydown.window.escape="show = false"
     @success-message.window="setSuccessMessage($event.detail.message)"
     @unsuccess-message.window="setErrorMessage($event.detail.message)"
     class="relative z-[1010]"
     aria-labelledby="modal-title" role="dialog"
     aria-modal="true">
    <div
         x-show="show"
         x-cloak
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

    <div
         x-show="show"
         x-cloak
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         class="fixed z-50 inset-0 overflow-y-auto">
        <div
             class="flex items-end sm:items-center justify-center min-h-full p-4 text-center sm:p-0">
            @isset($sale_id)
                <div
                     class="relative bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-5xl w-full">
                    <div class="bg-white shadow overflow-hidden sm:rounded-lg ">

                        <div class="bg-primary flex items-center justify-between px-6 py-4 text-white">
                            <div class="flex space-x-4 items-baseline">
                                <h1 class="text-2xl font-semibold leading-none">Invoice No: {{ $invoice_no }}</h1>
                            </div>
                        </div>

                        <div class="m-6">
                            <x-content-header-section>
                                <div class="grid grid-cols-12 gap-x-8 gap-y-6 w-full">
                                    <x-display-info-comp class="col-span-2" label="Invoice No"
                                                         displayValue="{{ isset($invoice_no) ? $invoice_no : '' }}" />

                                    <x-display-info-comp class="col-span-2" label="Sale Date"
                                                         displayValue="{{ $sale_date }}" />

                                    <x-display-info-comp class="col-span-2" label="Customer"
                                                         displayValue="{{ $sale->customer ? $sale->customer->customer_name : '' }}" />

                                    <x-display-info-comp class="col-span-2" label="Due Date"
                                                         displayValue="{{ $due_date }}" />

                                    <x-display-info-comp class="col-span-2" label="Payment Type"
                                                         displayValue="{{ $sale->paymentType->payment_type_name }}" />

                                    <div class="col-span-2">
                                        <label for="print" class="block text-sm font-medium text-gray-700"
                                               style="visibility: hidden">Print</label>
                                        <div class="mt-1">
                                            <button type="button" @click="$wire.print().then(open)"
                                                    class="h-full w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md disabled:bg-gray-300 disabled:text-gray-500 enabled:text-white enabled:bg-primary enabled:hover:bg-blue-900 focus:outline-none">
                                                Invoice
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </x-content-header-section>




                            <div class="h-[50vh] border overflow-y-auto relative rounded-md overflow-hidden shadow-md">
                                <table class="min-w-full border-separate " style="border-spacing: 0">
                                    <thead class="bg-gray-50">
                                        <tr class="divide-x">
                                            <x-th-slim-with-align align="left">Code</x-th-slim-with-align>
                                            <x-th>Item</x-th>
                                            <x-th-slim-with-align align="center" width="100px">Unit</x-th-slim-with-align>
                                            <x-th-slim-with-align align="center" width="150px">Price</x-th-slim-with-align>
                                            <x-th-slim-with-align align="center" width="100px">Qty</x-th-slim-with-align>
                                            <x-th-slim-with-align align="center" width="150px">Amount</x-th-slim-with-align>
                                            <x-th-slim-with-align align="center" width="150px">Discount</x-th-slim-with-align>
                                        </tr>
                                    </thead>
                                    <tbody
                                           class="bg-white">
                                        @foreach ($saleDetails as $index => $detail)
                                            <tr class="divide-x">
                                                <x-td>{{ $detail['item_code'] }}</x-td>
                                                <x-td>
                                                    {{ $detail['item_name'] }}
                                                </x-td>
                                                <x-td-slim-with-align align="center">
                                                    {{ $detail['unit'] }}
                                                </x-td-slim-with-align>

                                                <x-td-slim-with-align align="right">
                                                    {{ $detail['price'] }}
                                                </x-td-slim-with-align>
                                                <x-td-slim-with-align align="center">
                                                    {{ $detail['qty'] }}
                                                </x-td-slim-with-align>

                                                <x-td-slim-with-align align="right">
                                                    {{ $detail['qty'] * $detail['price'] }}
                                                </x-td-slim-with-align>

                                                <x-td-slim-with-align align="right">
                                                    {{ $detail['discount_amount'] }}
                                                </x-td-slim-with-align>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">
                                <form wire:submit.prevent="updateTax">
                                    <div class="grid grid-cols-12 gap-x-8 gap-y-6 w-full">
                                        <div class="col-span-2"></div>
                                        <div class="col-span-2">
                                            <label class="block text-sm font-medium text-gray-700">Sub Total</label>
                                            <div class="mt-1">
                                                <div
                                                     class="bg-gray-100 block border border-gray-300 py-2 px-3 overflow-hidden rounded-md shadow-sm sm:text-sm text-gray-500 w-full">
                                                    <span>{{ number_format($sub_total, 0, '.', ',') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-span-2">
                                            <label class="block text-sm font-medium text-gray-700">Discount</label>
                                            <div class="mt-1">
                                                <div
                                                     class="bg-gray-100 block border border-gray-300 py-2 px-3 overflow-hidden rounded-md shadow-sm sm:text-sm text-gray-500 w-full">
                                                    <span>{{ number_format($discount_amount, 0, '.', ',') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-span-2">
                                            <label class="block text-sm font-medium text-gray-700">Tax</label>
                                            <div class="mt-1">
                                                <div
                                                     class="bg-gray-100 block border border-gray-300 py-2 px-3 overflow-hidden rounded-md shadow-sm sm:text-sm text-gray-500 w-full">
                                                    <span>{{ number_format($tax_amount, 0, '.', ',') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-span-2">
                                            <label class="block text-sm font-medium text-gray-700">Total</label>
                                            <div class="mt-1">
                                                <div
                                                     class="bg-gray-100 block border border-gray-300 py-2 px-3 overflow-hidden rounded-md shadow-sm sm:text-sm text-gray-500 w-full">
                                                    <span>{{ number_format($total, 0, '.', ',') }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-span-2">
                                            <label class="block text-sm font-medium text-gray-700">Payment</label>
                                            <div class="mt-1">
                                                <div
                                                     class="bg-gray-100 block border border-gray-300 py-2 px-3 overflow-hidden rounded-md shadow-sm sm:text-sm text-gray-500 w-full">
                                                    <span>{{ number_format($payment, 0, '.', ',') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="py-3 bg-gray-200 px-6">
                            <div class="flex justify-between items-center bg-gray-200">
                                <div></div>
                                <div>
                                    <button @click="show = false" type="button"
                                            class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                        Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset
        </div>
    </div>
</div>
