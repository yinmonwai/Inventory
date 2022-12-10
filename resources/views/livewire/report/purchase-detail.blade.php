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

            <div>
                <x-export-button />
                <x-print-button />
            </div>
        </div>
    </x-content-header-section>


    <x-sticky-table-wrapper>
        <thead class="bg-gray-50">
            <tr class="divide-x">
                <x-th width="90px" align="center">Sr. No</x-th>
                <x-th width="150px">Purchase Date</x-th>
                <x-th>Item</x-th>
                <x-th width="120px" align="center">Price</x-th>
                <x-th width="100px" align="center">Qty</x-th>
                <x-th width="100px" align="center">Amount</x-th>
            </tr>
        </thead>
        <tbody class="bg-white">
            @foreach ($purchaseDetails as $index => $detail)
                <tr class="divide-x hover:bg-gray-200 transition-colors ease-out duration-150 cursor-pointer">
                    <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                    <x-td>{{ $detail->purchase->purchase_date }}</x-td>
                    <x-td>{{ $detail->item->item_name }}</x-td>
                    <x-td-slim-with-align align="right">
                        {{ number_format($detail->price) }}
                    </x-td-slim-with-align>
                    <x-td-slim-with-align align="center">{{ $detail->qty }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($detail->amount) }}
                    </x-td-slim-with-align>
                </tr>
            @endforeach
            <tr class="divide-x">
                <x-td-slim-with-align-font-bold align="right" colspan="5">Total</x-td-slim-with-align-font-bold>
                <x-td-slim-with-align-font-bold align="right">{{ number_format($purchaseDetails->sum('amount')) }}
                </x-td-slim-with-align-font-bold>
            </tr>
        </tbody>
    </x-sticky-table-wrapper>

</x-page-layout>
