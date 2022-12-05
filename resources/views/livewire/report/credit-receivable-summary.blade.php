<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-reports-page-links />
    </x-slot:staticSidebarContent>

    <x-content-header-section>
        <div class="flex items-center space-x-8">
            <x-datepicker-inline-label label="From" wire:model="date_from" />
            <x-datepicker-inline-label label="To" wire:model="date_to" />
        </div>


        <div class="sm:ml-16 sm:flex-none">
            {{-- <x-export-button></x-export-button>
            <x-print-button></x-print-button> --}}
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
                        {{ number_format($receivable->closing) }}
                    </x-td-slim-with-align>
                </tr>
            @endforeach
        </tbody>
    </x-sticky-table-wrapper>
</x-page-layout>
