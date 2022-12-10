<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-reports-page-links />
    </x-slot:staticSidebarContent>

    <x-content-header-section>
        <div class="flex items-center justify-between space-x-3 w-full">
            <div class="flex items-center space-x-8">
                <x-datepicker-inline-label label="From" wire:model="fromDate" />
                <x-datepicker-inline-label label="To" wire:model="toDate" />
                <x-table-filter-select-comp wire:model="selectedExpenseTypeId" label="All Expense Types" :options="$expenseTypes"
                                            for="expenseTypes"
                                            optionValue="id" optionDisplay="expense_type_name" />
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
                <x-th width="100px" align="center">Reg No</x-th>
                <x-th width="150px">Date</x-th>
                <x-th width="150px">Expense Type</x-th>
                <x-th>Description</x-th>
                <x-th width="150px" align="center">Price</x-th>
                <x-th width="150px" align="center">Qty</x-th>
                <x-th width="150px" align="center">Amount</x-th>
            </tr>
        </thead>
        <tbody class="bg-white">
            @foreach ($expenses as $index => $expense)
                <tr
                    class="divide-x bg-white text-gray-900">
                    <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="center">{{ $expense->id }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="left">{{ $expense->expense_date }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="left">{{ $expense->expenseType->expense_type_name }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="left">{{ $expense->description }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($expense->price, 0, '.', ',') }}
                    </x-td-slim-with-align>
                    <x-td-slim-with-align align="center">{{ $expense->qty }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($expense->amount) }}
                    </x-td-slim-with-align>
                </tr>
            @endforeach
            <tr class="divide-x">
                <x-td-slim-with-align-font-bold align="right" colspan="7">Total</x-td-slim-with-align-font-bold>
                <x-td-slim-with-align-font-bold align="right">{{ number_format($expenses->sum('amount')) }}
                </x-td-slim-with-align-font-bold>
            </tr>
        </tbody>
    </x-sticky-table-wrapper>
</x-page-layout>
