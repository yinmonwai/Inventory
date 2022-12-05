<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-credits-page-links />
    </x-slot:staticSidebarContent>

    <x-content-header-section>
        <div class="flex items-center space-x-8">
            <x-datepicker-inline-label label="From" wire:model="date_from" />
            <x-datepicker-inline-label label="To" wire:model="date_to" />
            <x-combobox class="col-span-2" wire:model="customerSearch" for="items" placeholder="Select a Customer">
                @foreach ($customers as $customer)
                    <li wire:key="{{ $customer->id }}"
                        @click='$wire.setSupplier({{ $customer->id }}, "{{ $customer->customer_name }}").then(show = false)'
                        class="relative cursor-default hover:text-white hover:bg-primary select-none py-2 pl-3 pr-9 text-gray-900"
                        role="customer" tabindex="-1">
                        <span class="block truncate">{{ $customer->customer_name }}</span>
                    </li>
                @endforeach
            </x-combobox>
        </div>


        <div class="sm:ml-16 sm:flex-none">
            @can('create', App\Models\SalesCreditSettle::class)
                <button class="inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto"
                        type="button" @click="$wire.emit('createSalesCreditSettle')">
                    Add Sales Credit Payment
                </button>
            @endcan
            {{-- <x-export-button></x-export-button>
            <x-print-button></x-print-button> --}}
        </div>
    </x-content-header-section>

    <x-sticky-table-wrapper>
        <thead class="bg-gray-50">
            <tr class="divide-x">
                <x-th width="80px">Sr. No</x-th>
                <x-th>Date</x-th>
                <x-th width="300px">Customer</x-th>
                <x-th align="center" width="150px">Payment</x-th>
                <x-th>Remark</x-th>
                <x-th width="150px"></x-th>
            </tr>
        </thead>

        <tbody class="bg-white">
            @foreach ($scss as $index => $scs)
                <tr class="divide-x" wire:key="{{ $scs->id }}">
                    <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                    <x-td width="150px">{{ $scs->payment_date }}</x-td>
                    <x-td>{{ $scs->customer->customer_name }}</x-td>
                    <x-td-slim-with-align align="right">{{ number_format($scs->amount) }}</x-td-slim-with-align>
                    <x-td>{{ $scs->remark }}</x-td>
                    <x-td>
                        <div class="inline-flex space-x-3 items-center">
                            @can('update', $scs)
                                <button class="text-primary hover:text-blue-900" type="button"
                                        wire:click="$emit('updateSalesCreditSettle', {{ $scs->id }})">Edit</button>
                            @endcan
                            @can('delete', $scs)
                                <button class="text-primary hover:text-blue-900" type="button"
                                        wire:click="$emit('deleteSalesCreditSettle', {{ $scs->id }})">Delete</button>
                            @endcan
                        </div>
                    </x-td>
                </tr>
            @endforeach
        </tbody>
    </x-sticky-table-wrapper>

    <livewire:credit-receivable.create />
    <livewire:credit-receivable.edit />
    <livewire:credit-receivable.delete />
</x-page-layout>
