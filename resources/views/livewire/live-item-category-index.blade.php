<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-items-page-links />
    </x-slot:staticSidebarContent>


    {{-- <x-content-header-section>
        <div class="flex items-center space-x-5">
            <x-table-filter-input class="w-72" wire:model="search" placeholder="Search items..." />
            @can('create', App\Models\Item::class)
            <button wire:click="$emit('createItemMain')" type="button"
                class="inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">
                Add Category
            </button>
            <button wire:click="$emit('createItemSub')" type="button"
                class="inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">
                Add Sub Category
            </button>
            @endcan
        </div>
    </x-content-header-section> --}}


    <div class="grid grid-cols-12 gap-x-8">
        <div class="col-span-6">
            <x-sticky-table-wrapper>
                <thead class="bg-gray-50">
                    <tr class="divide-x">
                        <x-th width="80px">Sr. No</x-th>
                        <x-th class="w-full">Category</x-th>
                        <x-th>Code</x-th>
                        <x-th width="100px" align="center">Subcategory Count</x-th>
                        <x-th width="200px">
                            <button wire:click="$emit('createItemMain')" type="button"
                                class="inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">
                                Add Category
                            </button>
                        </x-th>

                    </tr>
                </thead>
                <tbody class="bg-white">
                    @foreach ($categories as $index => $category)
                        <tr class="divide-x bg-white text-gray-900">
                            <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                            <x-td>{{ $category->item_main_name }}</x-td>
                            <x-td>{{ $category->item_main_code }}</x-td>
                            <x-td-slim-with-align align="center">{{ $category->item_subs_count }}</x-td-slim-with-align>
                            <x-td>
                                <button @disabled($category->id === $selectedItemMainId) type="button"
                                    wire:click="$set('selectedItemMainId', {{ $category->id }})"
                                    class="text-primary hover:text-blue-900 px-2 py-1 disabled:bg-primary disabled:text-white disabled:rounded-md">Select</button>

                                {{-- @can('update', $item) --}}
                                <button type="button" wire:click="$emit('editItemMain', {{ $category->id }})"
                                    class="ml-3 text-primary hover:text-blue-900">Edit</button>
                                {{-- @endcan --}}

                                {{-- @can('delete', $item) --}}
                                <button type="button" wire:click="$emit('deleteItemMain', {{ $category->id }})"
                                    class="ml-3 text-primary hover:text-blue-900">Delete</button>
                                {{-- @endcan --}}
                            </x-td>
                        </tr>
                    @endforeach
                </tbody>
            </x-sticky-table-wrapper>
        </div>
        <div class="col-span-6">
            <x-sticky-table-wrapper>
                <thead class="bg-gray-50">
                    <tr class="divide-x">
                        <x-th width="80px">Sr. No</x-th>
                        <x-th class="w-full">Sub Category</x-th>
                        <x-th>Code</x-th>
                        <x-th width="100px" align="center">Items Count</x-th>
                        <x-th width="200px">
                            <button wire:click="$emit('createItemSub', {{ $selectedItemMainId }})" type="button"
                                class="inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto">
                                Add Sub Category
                            </button>
                        </x-th>

                    </tr>
                </thead>
                <tbody class="bg-white">
                    @foreach ($subCategories as $index => $category)
                        <tr class="divide-x bg-white text-gray-900">
                            <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                            <x-td>{{ $category->item_sub_name }} <br>
                            </x-td>
                            <x-td>{{ $category->item_sub_code }}</x-td>
                            <x-td-slim-with-align align="center">{{ $category->items_count }}</x-td-slim-with-align>
                            <x-td>
                                {{-- @can('update', $item) --}}
                                <button type="button" wire:click="$emit('editItemSub', {{ $category->id }})"
                                    class="text-primary hover:text-blue-900">Edit</button>
                                {{-- @endcan --}}

                                {{-- @can('delete', $item) --}}
                                <button type="button" wire:click="$emit('deleteItemSub', {{ $category->id }})"
                                    class="ml-3 text-primary hover:text-blue-900">Delete</button>
                                {{-- @endcan --}}
                            </x-td>
                        </tr>
                    @endforeach
                </tbody>
            </x-sticky-table-wrapper>
        </div>

    </div>



    <livewire:live-item-category-create />
    <livewire:live-item-category-edit />
    <livewire:live-item-category-delete />

    <livewire:live-item-sub-create />
    <livewire:live-item-sub-edit />
    <livewire:live-item-sub-delete />
</x-page-layout>
