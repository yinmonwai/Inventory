<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-reports-page-links />
    </x-slot:staticSidebarContent>

    <x-content-header-section>
        <div class="flex items-center justify-between space-x-3 w-full">
            <div class="flex items-center space-x-8">
                <x-datepicker-inline-label label="From" wire:model="dateFrom" />
                <x-datepicker-inline-label label="To" wire:model="dateTo" />

                <x-combobox class="col-span-2" wire:model="customerSearch" for="items" placeholder="Select a Customer">
                    @foreach ($customers as $customer)
                        <li wire:key="{{ $customer->id }}"
                            @click='$wire.setCustomer({{ $customer->id }}, "{{ $customer->customer_name }}").then(show = false)'
                            class="relative cursor-default hover:text-white hover:bg-primary select-none py-2 pl-3 pr-9 text-gray-900"
                            role="customer" tabindex="-1">
                            <span class="block truncate">{{ $customer->customer_name }}</span>
                        </li>
                    @endforeach
                </x-combobox>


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
                <x-th width="90px" align="center">Sr. No</x-th>
                <x-th width="100px">Invoice No</x-th>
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
                    <x-td>{{ $summary->invoice_no }}</x-td>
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

            <tr class="divide-x">
                <x-td-slim-with-align-font-bold align="right" colspan="10">Total</x-td-slim-with-align-font-bold>
                <x-td-slim-with-align-font-bold align="right">{{ number_format($salesSummary->sum('total')) }}</x-td-slim-with-align>
            </tr>
        </tbody>
    </x-sticky-table-wrapper>

    <livewire:report.view-sales-invoice />
</x-page-layout>
