<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-sales-page-links />
    </x-slot:staticSidebarContent>


    <x-content-header-section>
        <div class="flex items-center space-x-8">
            <x-table-filter-input class="w-72" wire:model="search" placeholder="Search invoice or customer..." />

            <x-datepicker-inline-label label="From" wire:model="fromDate" />
            <x-datepicker-inline-label label="To" wire:model="toDate" />
        </div>

        <div class="sm:ml-16 sm:flex-none">
            {{-- @can('create', App\Models\Item::class) --}}
            <a href="{{ route('home.create') }}"
               class="inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">New
                Sale</a>
            {{-- <button wire:click="$emit('createSale')" type="button"
                    class="inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">
                New Sale
            </button> --}}
            {{-- @endcan --}}

            {{-- @can('viewAny', App\Models\Item::class) --}}
            {{-- <button wire:click="print" type="button"
                    class="ml-3 inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">
                Print
            </button> --}}
            {{-- @endcan --}}
        </div>
    </x-content-header-section>

    <x-sticky-table-wrapper>
        <thead class="bg-gray-50">
            <tr class="divide-x">
                <x-th width="80px">Sr. No</x-th>
                <x-th width="80px" align="center">Invoice No</x-th>
                <x-th width="80px" align="center">Date</x-th>
                <x-th class="w-full">Customer</x-th>
                <x-th width="80px" align="center">Due Date</x-th>
                <x-th width="100px" align="center">Payment</x-th>
                <x-th width="100px" align="center">Discount</x-th>
                <x-th width="100px" align="center">Total</x-th>
                <x-th width="200px"></x-th>

            </tr>
        </thead>
        <tbody class="bg-white">
            @foreach ($sales as $index => $sale)
                <tr
                    class="divide-x bg-white text-gray-900">
                    <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="center">{{ $sale->invoice_no }}</x-td-slim-with-align>
                    <x-td>{{ $sale->sale_date }}</x-td>
                    <x-td>{{ isset($sale->customer) ? $sale->customer->customer_name : '' }}
                    </x-td>
                    <x-td>{{ $sale->due_date }}</x-td>

                    <x-td-slim-with-align align="center">{{ $sale->paymentType->payment_type_name }}</x-td-slim-with-align>
                    <x-td align="right">{{ number_format($sale->discount_amount, 0, '.', ',') }}</x-td>
                    <x-td align="right">{{ number_format($sale->total, 0, '.', ',') }}</x-td>
                    <x-td>
                        <button type="button" @click="$wire.printInvoice('{{ $sale->id }}').then(open)"
                                class="text-primary hover:text-blue-900">Invoice</button>

                        {{-- <button type="button" wire:click="$emit('editSale', {{ $sale->id }})"
                                class="ml-3 text-primary hover:text-blue-900">Edit</button> --}}

                        <a href="{{ route('home.edit', $sale->id) }}" class="ml-3 text-primary hover:text-blue-900">Edit</a>

                        <button type="button" wire:click="$emit('deleteSale', {{ $sale->id }})"
                                class="ml-3 text-primary hover:text-blue-900">Delete</button>
                    </x-td>
                </tr>
            @endforeach
        </tbody>
    </x-sticky-table-wrapper>


    <livewire:live-sale-entry />
    {{-- <livewire:live-sale-create /> --}}
    {{-- <livewire:live-sale-edit /> --}}
    <livewire:live-sale-delete />

</x-page-layout>
