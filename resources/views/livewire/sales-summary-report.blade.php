<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-reports-page-links />
    </x-slot:staticSidebarContent>

    <x-content-header-section>
        <div class="flex items-center justify-between space-x-3 w-full">
            <div class="flex items-center space-x-8">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 sr-only">Search</label>
                    <div class="relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                 aria-hidden="true">
                                <path fill-rule="evenodd"
                                      d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                      clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input wire:model="search" type="text" name="search" id="search"
                               class="focus:ring-primary focus:border-primary block w-full pl-10 sm:text-sm border-gray-300 rounded-md"
                               placeholder="Search code or item...">
                    </div>
                </div>

                <x-datepicker-inline-label label="From" wire:model="dateFrom" />
                <x-datepicker-inline-label label="To" wire:model="dateTo" />

                <x-inline-checkbox-with-label wire:model="overDueOnly" for="overDueOnly" :isDisabled="false" value="1"
                                              label="Over Due Only" />
            </div>

            <div class="sm:ml-16 sm:flex-none">
                <button
                        class="ml-3 gap-2 inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto"
                        wire:click="export" type="button">
                    Export
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 110.037 107.5">
                        <path fill="#207245"
                              d="M57.55 0h7.425v10c12.513 0 25.025.025 37.537-.038 2.113.087 4.438-.062 6.275 1.2 1.287 1.85 1.138 4.2 1.225 6.325-.062 21.7-.037 43.388-.024 65.075-.062 3.638.337 7.35-.425 10.938-.5 2.6-3.625 2.662-5.713 2.75-12.95.037-25.912-.025-38.875 0v11.25h-7.763c-19.05-3.463-38.138-6.662-57.212-10V10.013C19.188 6.675 38.375 3.388 57.55 0z" />
                        <path fill="#fff"
                              d="M64.975 13.75h41.25V92.5h-41.25V85h10v-8.75h-10v-5h10V62.5h-10v-5h10v-8.75h-10v-5h10V35h-10v-5h10v-8.75h-10v-7.5z" />
                        <path fill="#207245" d="M79.975 21.25h17.5V30h-17.5v-8.75z" />
                        <path fill="#fff"
                              d="M37.025 32.962c2.825-.2 5.663-.375 8.5-.512a2607.344 2607.344 0 0 1-10.087 20.487c3.438 7 6.949 13.95 10.399 20.95a716.28 716.28 0 0 1-9.024-.575c-2.125-5.213-4.713-10.25-6.238-15.7-1.699 5.075-4.125 9.862-6.074 14.838-2.738-.038-5.476-.15-8.213-.263C19.5 65.9 22.6 59.562 25.912 53.312c-2.812-6.438-5.9-12.75-8.8-19.15 2.75-.163 5.5-.325 8.25-.475 1.862 4.888 3.899 9.712 5.438 14.725 1.649-5.312 4.112-10.312 6.225-15.45z" />
                        <path fill="#207245"
                              d="M79.975 35h17.5v8.75h-17.5V35zM79.975 48.75h17.5v8.75h-17.5v-8.75zM79.975 62.5h17.5v8.75h-17.5V62.5zM79.975 76.25h17.5V85h-17.5v-8.75z" />
                    </svg>
                </button>

                <button
                        class="ml-3 gap-2 inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto"
                        @click="$wire.print().then(open)" type="button">
                    Print
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">
                        <path fill="none" d="M0 0h64v64H0z" />
                        <path fill="#a3313a" d="m13 56-5.01-5H13v5zM51 56l5.01-5H51v5z" />
                        <path fill="#b2b2b2" d="M51 13h-7.99V5.01L51 13z" />
                        <path fill="#f1f1f1"
                              d="M43 5H14.59A1.59 1.59 0 0 0 13 6.59v51a1.6 1.6 0 0 0 1.59 1.6h34.82A1.6 1.6 0 0 0 51 57.54V13h-8Z" />
                        <path fill="#c84d52" d="M9 33h46a1 1 0 0 1 1 1v17H8V34a1 1 0 0 1 1-1Z" />
                        <path fill="#fff"
                              d="M23.67 43.13V46h-2v-8.18h3.2a3.09 3.09 0 0 1 2.22.73 2.55 2.55 0 0 1 .77 2 2.73 2.73 0 0 1-.34 1.35 2.39 2.39 0 0 1-1 .94 3.51 3.51 0 0 1-1.63.34zm2.2-2.63q0-1.08-1.2-1.08h-1v2.13h1q1.2 0 1.2-1.05zm9.82 3.5a3.63 3.63 0 0 1-1.48 1.45 4.7 4.7 0 0 1-2.27.52h-3.09v-8.15h3.09a4.75 4.75 0 0 1 2.27.51 3.54 3.54 0 0 1 1.48 1.44 4.3 4.3 0 0 1 .51 2.13 4.36 4.36 0 0 1-.51 2.1zm-2.13-.41a2.64 2.64 0 0 0 0-3.45 2.5 2.5 0 0 0-1.8-.61h-.93v4.67h.93a2.5 2.5 0 0 0 1.8-.58zm9.1-5.77v1.58H39.3v1.79h2.59v1.5H39.3V46h-2v-8.18z" />
                        <path fill="none" stroke="#c84d52" stroke-miterlimit="10"
                              d="M32.9 10.53a5.14 5.14 0 0 1-.2 2.06c-.89 3.07-3.87 14.26-6.12 15.85-3.21 2.28-4.88-.31-3.17-2.15S35.44 22 38.73 22c4.28 0 3.73 3.79 1.3 3.56-2.74-.26-9.59-4.93-10-13.81-.18-3.16 2.56-3.75 2.87-1.22Z" />
                    </svg>
                </button>
            </div>
        </div>
    </x-content-header-section>


    <x-sticky-table-wrapper>
        <thead class="bg-gray-50">
            <tr class="divide-x">
                <x-th></x-th>
                <x-th width="80px" align="center">Sr. No</x-th>
                <x-th width="80px" align="center">Invoice No</x-th>
                <x-th>Date</x-th>
                <x-th width="150px">Customer</x-th>
                <x-th width="150px">Payment Type</x-th>
                <x-th width="150px">Due Date</x-th>
                <x-th align="center">Sub Total</x-th>
                <x-th align="center">Discount</x-th>
                <x-th align="center">Tax</x-th>
                <x-th align="center">Total Amount</x-th>
            </tr>
        </thead>
        <tbody class="bg-white">
            @foreach ($salesSummary as $index => $summary)
                <tr class="divide-x">
                    <x-td-slim-nopadding>
                        <button type="button"
                                wire:click="$emit('showInvoice', '{{ $summary->id }}')"
                                class="enabled:hover:bg-gray-200 p-1 rounded-md">

                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                 stroke="currentColor" class="w-6 text-gray-500 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </button>
                    </x-td-slim-nopadding>
                    <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="center">{{ $summary->invoice_no }}</x-td-slim-with-align>
                    <x-td>{{ $summary->sale_date }}</x-td>
                    <x-td>{{ $summary->customer ? $summary->customer->customer_name : '' }}</x-td>
                    <x-td>{{ $summary->paymentType->payment_type_name }}</x-td>
                    <x-td>{{ $summary->due_date }}</x-td>
                    <x-td-slim-with-align align="right">{{ number_format($summary->sub_total) }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($summary->discount_amount) }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($summary->tax_amount) }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="right">{{ number_format($summary->total) }}</x-td-slim-with-align>
                </tr>
            @endforeach
        </tbody>
    </x-sticky-table-wrapper>

    <livewire:view-invoice />
</x-page-layout>
