<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-credits-page-links />
    </x-slot:staticSidebarContent>

    <x-content-header-section>
        <div class="flex items-center space-x-8">
            <x-datepicker-inline-label label="From" wire:model="date_from" />
            <x-datepicker-inline-label label="To" wire:model="date_to" />
            <x-combobox class="col-span-2" wire:model="supplierSearch" for="items" placeholder="Select a Supplier">
                @foreach ($suppliers as $supplier)
                    <li wire:key="{{ $supplier->id }}"
                        @click='$wire.setSupplier({{ $supplier->id }}, "{{ $supplier->supplier_name }}").then(show = false)'
                        class="relative cursor-default hover:text-white hover:bg-primary select-none py-2 pl-3 pr-9 text-gray-900"
                        role="supplier" tabindex="-1">
                        <span class="block truncate">{{ $supplier->supplier_name }}</span>
                    </li>
                @endforeach
            </x-combobox>
        </div>


        <div class="sm:ml-16 sm:flex-none">
            @can('create', App\Models\PurchaseCreditSettle::class)
                <button class="inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto"
                        type="button" @click="$wire.emit('createPurchaseCreditSettle')">
                    Add Purchase Credit Payment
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
                <x-th width="300px">Supplier</x-th>
                <x-th align="center" width="150px">Payment</x-th>
                <x-th>Remark</x-th>
                <x-th width="150px"></x-th>
            </tr>
        </thead>

        <tbody class="bg-white">
            @foreach ($pcss as $index => $pcs)
                <tr class="divide-x" wire:key="{{ $pcs->id }}">
                    <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                    <x-td width="150px">{{ $pcs->payment_date }}</x-td>
                    <x-td>{{ $pcs->supplier->supplier_name }}</x-td>
                    <x-td-slim-with-align align="right">{{ number_format($pcs->amount) }}</x-td-slim-with-align>
                    <x-td>{{ $pcs->remark }}</x-td>
                    <x-td>
                        <div class="inline-flex space-x-3 items-center">
                            @can('update', $pcs)
                                <button class="text-primary hover:text-blue-900" type="button"
                                        wire:click="$emit('updatePurchaseCreditSettle', {{ $pcs->id }})">Edit</button>
                            @endcan
                            @can('delete', $pcs)
                                <button class="text-primary hover:text-blue-900" type="button"
                                        wire:click="$emit('deletePurchaseCreditSettle', {{ $pcs->id }})">Delete</button>
                            @endcan
                        </div>
                    </x-td>
                </tr>
            @endforeach
        </tbody>
    </x-sticky-table-wrapper>

    <livewire:credit-payable.create />
    <livewire:credit-payable.edit />
    <livewire:credit-payable.delete />
</x-page-layout>
