<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-items-page-links />
    </x-slot:staticSidebarContent>


    <x-content-header-section>
        <div class="flex items-center space-x-8">
            <x-table-filter-input class="w-72" wire:model="search" placeholder="Search items..." />
            <x-table-filter-select-comp wire:model="selectedItemCategoryId" label="Select a Category" :options="$itemCategories"
                                        for="selectedItemCategoryId"
                                        optionValue="id" optionDisplay="item_category_name" />
            <div>
                <x-inline-checkbox-with-label wire:model="reorderOnly" for="reorderOnly" :isDisabled="false" label="View Reorder Only"
                                              value="1" />
            </div>
        </div>

        <div class="sm:ml-16 sm:flex-none">
            {{-- @can('create', App\Models\Item::class) --}}
            <button wire:click="$emit('createItem')" type="button"
                    class="inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">
                Add Item
            </button>
            {{-- @endcan --}}

            {{-- @can('viewAny', App\Models\Item::class) --}}
            <button wire:click="print" type="button"
                    class="ml-3 inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">
                Print
            </button>
            {{-- @endcan --}}
        </div>

    </x-content-header-section>


    <x-sticky-table-wrapper>
        <thead class="bg-gray-50">
            <tr class="divide-x">
                <x-th width="80px">Sr. No</x-th>
                <x-th width="80px" align="center">Item Code</x-th>
                <x-th class="w-full">Item</x-th>
                <x-th width="100px" align="center">Unit</x-th>
                <x-th width="100px" align="center">Purchase Price</x-th>
                <x-th width="100px" align="center">Sales Price</x-th>
                <x-th width="100px" align="center">Reorder</x-th>
                <x-th width="80px" align="center">Current Qty</x-th>
                <x-th width="200px"></x-th>

            </tr>
        </thead>
        <tbody class="bg-white">
            @foreach ($items as $index => $item)
                <tr
                    class="divide-x bg-white text-gray-900">
                    <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="center">{{ $item->item_code }}</x-td-slim-with-align>
                    <x-td>{{ $item->item_name }}</x-td>
                    <x-td-slim-with-align align="center">{{ $item->unit }}</x-td-slim-with-align>
                    <x-td align="right">{{ number_format($item->purchase_price, 0, '.', ',') }}</x-td>
                    <x-td align="right">{{ number_format($item->sales_price, 0, '.', ',') }}</x-td>
                    <x-td-slim-with-align align="center">{{ $item->reorder }}</x-td-slim-with-align>
                    <x-td-slim-with-align align="center">
                        {{ $item->current_qty }}
                    </x-td-slim-with-align>
                    <x-td>
                        {{-- @can('update', $item) --}}
                        <button type="button" wire:click="$emit('editItem', {{ $item->id }})"
                                class="text-primary hover:text-blue-900">Edit</button>
                        {{-- @endcan --}}

                        {{-- @can('delete', $item) --}}
                        <button type="button" wire:click="$emit('deleteItem', {{ $item->id }})"
                                class="ml-3 text-primary hover:text-blue-900">Delete</button>
                        {{-- @endcan --}}
                    </x-td>
                </tr>
            @endforeach
        </tbody>
    </x-sticky-table-wrapper>

    <livewire:live-item-create />
    <livewire:live-item-edit />
    <livewire:live-item-delete />
</x-page-layout>
