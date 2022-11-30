<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-reports-page-links />
    </x-slot:staticSidebarContent>

    <x-content-header-section>
        <div class="flex items-center justify-between space-x-3 w-full">
            <div class="flex items-center space-x-8">
                <x-datepicker-inline-label label="From" wire:model="fromDate" />
                <x-datepicker-inline-label label="To" wire:model="toDate" />
            </div>

            <div>
                <x-export-button />
                <x-print-button />
            </div>
        </div>
    </x-content-header-section>


    <div class="max-w-2xl">
        <x-sticky-table-wrapper>
            <thead class="bg-gray-50">
                <tr class="divide-x">
                    <x-th width="90px" align="center">Sr. No</x-th>
                    <x-th>Expense Type</x-th>
                    <x-th width="150px" align="center">Amount</x-th>
                </tr>
            </thead>
            <tbody class="bg-white">
                @foreach ($expenseTypes as $index => $type)
                    <tr
                        class="divide-x bg-white text-gray-900">
                        <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                        <x-td-slim-with-align align="left">{{ $type->expense_type_name }}</x-td-slim-with-align>
                        <x-td-slim-with-align align="right">{{ number_format($type->expenses->sum('amount'), 0, '.', ',') }}
                        </x-td-slim-with-align>
                    </tr>
                @endforeach
            </tbody>
        </x-sticky-table-wrapper>
    </div>
</x-page-layout>
