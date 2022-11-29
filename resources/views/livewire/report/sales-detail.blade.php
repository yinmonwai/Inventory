<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-reports-page-links />
    </x-slot:staticSidebarContent>

    <x-content-header-section>
        <div class="flex items-center justify-between space-x-3 w-full">
            <div class="flex items-center space-x-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 sr-only" for="search">Search</label>
                    <div class="relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input
                            class="focus:ring-primary focus:border-primary block w-full pl-10 sm:text-sm border-gray-300 rounded-md"
                            id="search" wire:model="search" type="text" name="search"
                            placeholder="Search code or item...">
                    </div>
                </div>


                <x-datepicker-inline-label label="From" wire:model="dateFrom" />
                <x-datepicker-inline-label label="To" wire:model="dateTo" />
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
                <x-th width="80px" align="center">Sr. No</x-th>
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
