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



    @if ($expenseGroup->count() > 0)
        @foreach ($expenseGroup as $key => $expenses)
            <div class="mb-8">
                <div class="mb-3">
                    <h1>Expense Type: {{ $key }}</h1>
                </div>
                <x-sticky-table-wrapper-no-pb>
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
                                <x-td-slim-with-align align="right">{{ number_format($expense->price * $expense->qty, 0, '.', ',') }}
                                </x-td-slim-with-align>
                            </tr>
                        @endforeach
                        <tr class="divide-x">
                            <x-td-slim-with-align-no-bb colspan="7" align="right"><span class="font-extrabold pr-10">Total</span>
                            </x-td-slim-with-align-no-bb>
                            <x-td-slim-with-align-no-bb colspan="1" align="right">
                                <span class="font-bold">
                                    {{ number_format($expenses->sum('amount'), 0, '.', ',') }}
                                </span>
                            </x-td-slim-with-align-no-bb>
                        </tr>
                    </tbody>
                </x-sticky-table-wrapper-no-pb>
            </div>
        @endforeach
    @else
        <div class="bg-gray-100 h-96 rounded-md grid place-content-center">
            <h1>No Expense to show</h1>
        </div>
    @endif
</x-page-layout>
