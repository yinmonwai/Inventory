<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-reports-page-links />
    </x-slot:staticSidebarContent>

    <x-content-header-section>
        <div class="flex items-center justify-between space-x-3 w-full">
            <div class="flex items-center space-x-8">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 sr-only">Search</label>
                    <div class="relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                 aria-hidden="true">
                                <path fill-rule="evenodd"
                                      d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                      clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input wire:model="search" type="text" name="search" id="search"
                               class="focus:ring-primary focus:border-primary block w-full pl-10 sm:text-sm border-gray-300 rounded-md"
                               placeholder="Search code or item...">
                    </div>
                </div>

                <x-datepicker-inline-label label="From" wire:model="dateFrom" />
                <x-datepicker-inline-label label="To" wire:model="dateTo" />

                <x-inline-checkbox-with-label wire:model="overDueOnly" for="overDueOnly" :isDisabled="false" value="1"
                                              label="Over Due Only" />
            </div>

            <div class="sm:ml-16 sm:flex-none">
                <x-export-button></x-export-button>
                <x-print-button></x-print-button>
            </div>
        </div>
    </x-content-header-section>


    <x-sticky-table-wrapper>
        <thead class="bg-gray-50">
            <tr class="divide-x">
                <x-th></x-th>
                <x-th width="80px" align="center">Sr. No</x-th>
                <x-th width="80px" align="center">Invoice No</x-th>
                <x-th>Date</x-th>
                <x-th width="150px">Customer</x-th>
                <x-th width="150px">Payment Type</x-th>
                <x-th width="150px">Due Date</x-th>
                <x-th align="center">Sub Total</x-th>
                <x-th align="center">Discount</x-th>
                <x-th align="center">Tax</x-th>
                <x-th align="center">Total Amount</x-th>
            </tr>
        </thead>
        <tbody class="bg-white">
            @foreach ($salesSummary as $index => $summary)
                <tr class="divide-x">
                    <x-td-slim-nopadding>
                        <button type="button"
                                wire:click="$emit('showInvoice', '{{ $summary->id }}')"
                                class="enabled:hover:bg-gray-200 p-1 rounded-md">

                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                 stroke="currentColor" class="w-6 text-gray-500 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </button>
                    </x-td-slim-nopadding>
                    <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="center">{{ $summary->invoice_no }}</x-td-slim-with-align>
                    <x-td>{{ $summary->sale_date }}</x-td>
                    <x-td>{{ $summary->customer ? $summary->customer->customer_name : '' }}</x-td>
                    <x-td>{{ $summary->paymentType->payment_type_name }}</x-td>
                    <x-td>{{ $summary->due_date }}</x-td>
                    <x-td-slim-with-align align="right">{{ number_format($summary->sub_total) }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($summary->discount_amount) }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($summary->tax_amount) }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($summary->total) }}</x-td-slim-with-align>
                </tr>
            @endforeach
        </tbody>
    </x-sticky-table-wrapper>

    <livewire:report.view-sales-invoice />
</x-page-layout>
