<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-reports-page-links />
    </x-slot:staticSidebarContent>

    <x-content-header-section>
        <div class="flex items-center justify-between space-x-3 w-full">
            <div class="flex items-center space-x-8">
                <x-datepicker-inline-label label="From" wire:model="dateFrom" />
                <x-datepicker-inline-label label="To" wire:model="dateTo" />
                <x-table-filter-input wire:model="search" placeholder="Search Item or Code" />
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
                <x-th width="90px" align="center">Sr. No</x-th>
                <x-th width="120px" align="center">Code</x-th>
                <x-th>Item</x-th>
                <x-th width="80px" align="center">Qty</x-th>
                <x-th width="120px" align="center">Amount</x-th>
            </tr>
        </thead>
        <tbody class="bg-white">
            @foreach ($saleDetails as $index => $detail)
                <tr class="divide-x hover:bg-gray-200 transition-colors ease-out duration-150 cursor-pointer">
                    <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="center">{{ $detail->item->item_code }}</x-td-slim-with-align>
                    <x-td>{{ $detail->item->item_name }}</x-td>
                    <x-td-slim-with-align align="center">{{ $detail->total_qty }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ $detail->total_sale }}</x-td-slim-with-align>
                </tr>
            @endforeach
        </tbody>
    </x-sticky-table-wrapper>

</x-page-layout>
