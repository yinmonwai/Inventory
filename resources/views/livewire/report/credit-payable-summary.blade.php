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
            <x-export-button></x-export-button>
            <x-print-button></x-print-button>
        </div>
    </x-content-header-section>

    <x-sticky-table-wrapper>
        <thead class="bg-gray-50">
            <tr class="divide-x">
                <x-th width="80px">Sr. No</x-th>
                <x-th>Supplier</x-th>
                <x-th align="center" width="150px">Opening</x-th>
                <x-th align="center" width="150px">Credit Purchases</x-th>
                <x-th align="center" width="150px">Payment</x-th>
                <x-th align="center" width="150px">Closing</x-th>
            </tr>
        </thead>

        <tbody class="bg-white">
            @php
                $total = 0;
            @endphp
            @foreach ($payables as $index => $payble)
                <tr class="divide-x" wire:key="{{ $payble->id }}">
                    <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                    <x-td>{{ $payble->supplier_name }}</x-td>
                    <x-td-slim-with-align align="right">{{ number_format($payble->opening) }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($payble->credit_purchases) }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($payble->payment) }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">
                        {{ number_format($payble->closing) }}
                    </x-td-slim-with-align>
                </tr>
                @php
                    $total += $payble->closing;
                @endphp
            @endforeach
            <tr class="divide-x">
                <x-td-slim-with-align-font-bold align="right" colspan="5">Total</x-td-slim-with-align-font-bold>
                <x-td-slim-with-align-font-bold align="right">{{ number_format($total) }}</x-td-slim-with-align-font-bold>
            </tr>
        </tbody>
    </x-sticky-table-wrapper>
</x-page-layout>
