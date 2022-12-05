<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-credits-page-links />
    </x-slot:staticSidebarContent>

    <x-content-header-section>
        <div class="flex items-center space-x-8">
            <x-datepicker-inline-label label="From" wire:model="date_from" />
            <x-datepicker-inline-label label="To" wire:model="date_to" />
        </div>


        <div class="sm:ml-16 sm:flex-none">
            <x-export-button></x-export-button>
            <x-print-button></x-print-button>
        </div>
    </x-content-header-section>

    <x-sticky-table-wrapper>
        <thead class="bg-gray-50">
            <tr class="divide-x">
                <x-th width="80px">Sr. No</x-th>
                <x-th>Customer</x-th>
                <x-th align="center" width="150px">Opening</x-th>
                <x-th align="center" width="150px">Credit Sales</x-th>
                <x-th align="center" width="150px">Payment</x-th>
                <x-th align="center" width="150px">Closing</x-th>
                <x-th></x-th>
            </tr>
        </thead>

        <tbody class="bg-white">
            @foreach ($receivables as $index => $receivable)
                <tr class="divide-x" wire:key="{{ $receivable->id }}">
                    <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                    <x-td>{{ $receivable->customer_name }}</x-td>
                    <x-td-slim-with-align align="right">{{ number_format($receivable->opening) }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($receivable->credit_sales) }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($receivable->payments) }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">
                        {{ number_format($receivable->opening + $receivable->credit_sales - $receivable->payments) }}
                    </x-td-slim-with-align>
                    <x-td>
                        <div class="inline-flex space-x-3 items-center">
                            {{-- @can('update', $customer) --}}
                            <button class="text-primary hover:text-blue-900" type="button"
                                    wire:click="$emit('settleCreditReceivable', {{ $receivable->id }})">Settle</button>
                            {{-- @endcan
                            @can('delete', $receivable) --}}
                            {{-- <button class="text-primary hover:text-blue-900" type="button"
                                    wire:click="$emit('deleteCustomer', {{ $receivable->id }})">Delete</button> --}}
                            {{-- @endcan --}}
                        </div>
                    </x-td>
                </tr>
            @endforeach
        </tbody>
    </x-sticky-table-wrapper>

    <livewire:credit-receivable.create />
    {{-- <livewire:credit-receivable.edit /> --}}
    {{-- <livewire:customer.edit />
    <livewire:customer.delete /> --}}
</x-page-layout>
