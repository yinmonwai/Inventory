<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-reports-page-links />
    </x-slot:staticSidebarContent>

    <x-content-header-section>
        <div class="flex items-center justify-between space-x-3 w-full">
            <div class="flex items-center space-x-4">
                <x-table-filter-select-comp wire:model="selectedExpenseTypeId" label="All Expense Types" :options="$expenseTypes"
                                            for="expenseTypes"
                                            optionValue="id" optionDisplay="expense_type_name" />
                <x-datepicker-inline-label label="From" wire:model="fromDate" />
                <x-datepicker-inline-label label="To" wire:model="toDate" />
            </div>

            <div>
                <x-export-button />
                <x-print-button />
            </div>
        </div>
    </x-content-header-section>



    <x-sticky-table-wrapper-no-pb>
        <thead class="bg-gray-50">
            <tr class="divide-x">
                <x-th width="50px" align="center">Sr. No</x-th>
                <x-th width="50px" align="center">Reg No</x-th>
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
                    <x-td-slim-with-align align="right">{{ number_format($expense->price * $expense->qty, 0, '.', ',') }}
                    </x-td-slim-with-align>
                </tr>
            @endforeach
        </tbody>
    </x-sticky-table-wrapper-no-pb>
</x-page-layout>
