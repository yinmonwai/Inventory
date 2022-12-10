<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-reports-page-links />
    </x-slot:staticSidebarContent>

    <x-content-header-section>
        <div class="flex items-center justify-between space-x-3 w-full">
            <div class="flex items-center space-x-8">
                <x-datepicker-inline-label label="From" wire:model="dateFrom" />
                <x-datepicker-inline-label label="To" wire:model="dateTo" />



                <x-combobox class="col-span-2" wire:model="supplierSearch" for="items" placeholder="Select a Supplier">
                    @foreach ($suppliers as $supplier)
                        <li wire:key="{{ $supplier->id }}"
                            @click='$wire.setSupplier({{ $supplier->id }}, "{{ $supplier->supplier_name }}").then(show = false)'
                            class="relative cursor-default hover:text-white hover:bg-primary select-none py-2 pl-3 pr-9 text-gray-900"
                            role="supplier" tabindex="-1">
                            <span class="block truncate">{{ $supplier->supplier_name }}</span>
                        </li>
                    @endforeach
                </x-combobox>
            </div>

            <div>
                <x-export-button />
                <x-print-button />
            </div>
        </div>
    </x-content-header-section>


    <x-sticky-table-wrapper>
        <thead class="bg-gray-50">
            <tr class="divide-x">
                <x-th width="50px"></x-th>
                <x-th align="center" width="90px">Sr. No</x-th>
                <x-th align="center" width="100px">Reg No</x-th>
                <x-th>Invoice No</x-th>
                <x-th>Supplier</x-th>
                <x-th>Purchase Date</x-th>
                <x-th align="center">Cash</x-th>
                <x-th align="center">Credit</x-th>
                <x-th align="center">Total Amount</x-th>
            </tr>
        </thead>
        <tbody class="bg-white">
            @foreach ($purchaseSummary as $index => $summary)
                <tr class="divide-x hover:bg-gray-200 transition-colors ease-out duration-150 cursor-pointer">
                    <x-td-slim-nopadding>
                        <button type="button"
                                wire:click="$emit('showPurchaseInvoice', '{{ $summary->id }}')"
                                class="enabled:hover:bg-gray-200 p-1 rounded-md">

                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                 stroke="currentColor" class="w-6 text-gray-500 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </button>
                    </x-td-slim-nopadding>
                    <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="center">{{ $summary->id }}</x-td-slim-with-align>
                    <x-td>{{ $summary->invoice_no }}</x-td>
                    <x-td>{{ $summary->supplier?->supplier_name }}</x-td>
                    <x-td>{{ $summary->purchase_date }}</x-td>
                    <x-td-slim-with-align align="right">{{ number_format($summary->cash) }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($summary->credit) }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($summary->total_amount) }}</x-td-slim-with-align>
                </tr>
            @endforeach
            <tr class="divide-x">
                <x-td-slim-with-align-font-bold align="right" colspan="8">Total</x-td-slim-with-align-font-bold>
                <x-td-slim-with-align-font-bold align="right">{{ number_format($purchaseSummary->sum('total_amount')) }}
                </x-td-slim-with-align-font-bold>
            </tr>
        </tbody>
    </x-sticky-table-wrapper>

    {{-- <livewire:live-view-purchase-invoice /> --}}
</x-page-layout>
