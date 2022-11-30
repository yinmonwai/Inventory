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
        <x-sticky-table-wrapper-no-pb>
            <thead class="bg-gray-50">
                <tr class="divide-x">
                    <x-th>Income</x-th>
                    <x-th width="120px" align="center">Amount</x-th>
                    <x-th>Expense</x-th>
                    <x-th width="120px" align="center">Amount</x-th>
                </tr>
            </thead>

            <tbody class="bg-white">
                @php
                    $range = 0;
                    $total_income = 0;
                    $total_expense = 0;
                    if (count($incomes) > count($expenses)) {
                        $range = count($incomes);
                    } else {
                        $range = count($expenses);
                    }
                @endphp

                @for ($i = 0; $i < $range; $i++)
                    <tr
                        class="divide-x bg-white text-gray-900">
                        <x-td>{{ isset($incomes[$i]) ? $incomes[$i]->income : '' }}</x-td>
                        <x-td-slim-with-align align="right">
                            {{ isset($incomes[$i]) ? number_format($incomes[$i]->amount, 0, '.', ',') : '' }}
                        </x-td-slim-with-align>

                        {{-- Expense --}}
                        <x-td align="left">{{ isset($expenses[$i]) ? $expenses[$i]->expense : '' }}
                        </x-td>
                        <x-td-slim-with-align align="right">
                            {{ isset($expenses[$i]) ? number_format($expenses[$i]->amount, 0, '.', ',') : '' }}
                        </x-td-slim-with-align>
                    </tr>
                    @php
                        $total_income += isset($incomes[$i]) ? $incomes[$i]->amount : 0;
                        $total_expense += isset($expenses[$i]) ? $expenses[$i]->amount : 0;
                    @endphp
                @endfor
                <tr class="divide-x">
                    <x-td><span class="font-bold">Total Income</span></x-td>
                    <x-td-slim-with-align align="right"><span class="font-bold">{{ number_format($total_income, 0, '.', ',') }}</span>
                    </x-td-slim-with-align>
                    <x-td align="left"><span class="font-bold">Total Expense</span></x-td>
                    <x-td-slim-with-align align="right"><span class="font-bold">{{ number_format($total_expense, 0, '.', ',') }}</span>
                    </x-td-slim-with-align>
                </tr>
                <tr class="divide-x">
                    <x-td-with-align-no-bb align="center" colspan=3>
                        <span class="font-bold">Profit</span>
                    </x-td-with-align-no-bb>
                    <x-td-slim-with-align-no-bb align="right"><span
                              class="font-bold">{{ number_format($total_income - $total_expense, 0, '.', ',') }}
                        </span></x-td-slim-with-align-no-bb>
                </tr>

            </tbody>
            </x-sticky-table-wrapper>
    </div>
</x-page-layout>
