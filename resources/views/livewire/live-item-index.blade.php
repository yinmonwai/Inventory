<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-items-page-links />

    </x-slot:staticSidebarContent>

    <div class="grid grid-cols-12 gap-x-4">
        <div class="col-span-12">
            <x-content-header-section>
                <div class="flex items-center space-x-8">
                    <x-table-filter-input class="w-72" wire:model="search" placeholder="Search items..." />
                    <div>
                        <x-inline-checkbox-with-label wire:model="reorderOnly" for="reorderOnly" :isDisabled="false"
                            label="View Reorder Only" value="1" />
                    </div>
                </div>

                <div class="sm:ml-16 sm:flex-none">
                    {{-- @can('create', App\Models\Item::class) --}}
                    <button
                        class="inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto"
                        wire:click="$emit('createItem', {{ $parentCategoryId }}, {{ $childCategoryId }})"
                        type="button">
                        Add Item
                    </button>
                    {{-- @endcan --}}

                    {{-- @can('viewAny', App\Models\Item::class) --}}
                    <button
                        class="ml-3 inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto"
                        @click="$wire.print().then(open)" type="button">
                        Print
                    </button>
                    {{-- @endcan --}}
                </div>
            </x-content-header-section>
        </div>


        <div class="col-span-3 border overflow-y-auto relative rounded-xl shadow-md p-3"
            style="height: calc(100vh - 175px)">
            <div class="text-sm" x-data="{
                parent: @entangle('parentCategoryId'),
                child: @entangle('childCategoryId'),
            }">
                <ul class="flex flex-col space-y-0.5">
                    <li>
                        <button class="px-2 py-2 cursor-pointer w-full flex justify-between" type="button"
                            :class="parent ? 'opacity-60' : 'text-primary font-bold bg-primary/10 rounded-md'"
                            @click="$wire.set('selectedCategoryId', parent = child = null)">
                            <span>All</span>
                            <span>{{ $allCount }}</span>
                        </button>

                    </li>

                    @foreach ($mainItemCategories as $category)
                        <li wire:key="main_{{ $category->id }}" x-data="{
                            show: false,
                        }">
                            <div class="flex items-center"
                                :class="parent == '{{ $category->id }}' ? 'text-primary font-bold bg-primary/10 rounded-md' :
                                    'opacity-60'">
                                <button class="px-2.5 py-1.5" @click="show = !show; parent = '{{ $category->id }}'">
                                    <svg class="w-3 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                        fill="currentColor" :class="show ? 'rotate-90' : ''">
                                        <path
                                            d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z" />
                                    </svg>
                                </button>
                                <x-context-menu>
                                    <x-slot:trigger>
                                        <button class="pr-2 py-2 cursor-pointer flex-1 flex justify-between"
                                            type="button"
                                            @click="parent = '{{ $category->id }}' ; $wire.switchParentCategory('{{ $category->id }}')">

                                            <span>{{ $category->item_main_name }}</span>
                                            <span>{{ $category->items_count }}</span>
                                        </button>
                                    </x-slot:trigger>
                                    <x-slot:content>
                                        <div class="bg-white w-52 rounded-lg border flex flex-col overflow-hidden">
                                            <button
                                                class="py-2 hover:bg-gray-50 cursor-pointer flex-1 flex justify-between px-3 font-semibold"
                                                type="button" @click="livewire.emit('createItemMain')">
                                                New Category
                                            </button>

                                            <button
                                                class="py-2 hover:bg-gray-50 cursor-pointer flex-1 flex justify-between px-3 font-semibold"
                                                type="button"
                                                @click="livewire.emit('createItemSub', {{ $category->id }})">
                                                New Subcategory
                                            </button>

                                            <button
                                                class="border-t py-2 hover:bg-gray-50 cursor-pointer flex-1 flex justify-between px-3 font-semibold"
                                                type="button"
                                                @click="livewire.emit('editItemMain', {{ $category->id }})">
                                                Edit
                                            </button>
                                            <button
                                                class="border-t py-2 hover:bg-gray-50 cursor-pointer flex-1 flex justify-between px-3 font-semibold"
                                                type="button"
                                                @click="livewire.emit('deleteItemMain', {{ $category->id }})">
                                                Delete
                                            </button>
                                        </div>
                                    </x-slot:content>
                                </x-context-menu>
                            </div>

                            <ul class="ml-3.5 my-2 border-l-2 pl-2 flex flex-col space-y-0.5" x-show="show">
                                @foreach ($category->itemSubs as $child)
                                    <li wire:key="sub_{{ $child->id }}"
                                        :class="child == '{{ $child->id }}' ?
                                            'bg-primary/10 rounded-md text-primary font-bold' : 'opacity-60'">
                                        <x-context-menu>
                                            <x-slot:trigger>
                                                <button
                                                    class="cursor-pointer flex justify-between flex-1 px-2 py-1.5 w-full font-semibold"
                                                    type="button"
                                                    wire:click="switchChildCategory('{{ $child->id }}')"
                                                    wire:key="{{ $child->id }}">
                                                    <span
                                                        :class="{ 'text-secondary': child == '{{ $child->id }}' }">{{ $child->item_sub_name }}</span>
                                                    <span>{{ $child->items_count }}</span>
                                                </button>
                                            </x-slot:trigger>
                                            <x-slot:content>
                                                <div
                                                    class="bg-white w-52 rounded-lg border flex flex-col overflow-hidden">
                                                    <button
                                                        class="py-2 hover:bg-gray-50 cursor-pointer flex-1 flex justify-between px-3 font-semibold"
                                                        type="button"
                                                        @click="livewire.emit('createItem', {{ $category->id }}, {{ $child->id }})">
                                                        Add Item
                                                    </button>

                                                    <button
                                                        class="py-2 hover:bg-gray-50 cursor-pointer flex-1 flex justify-between px-3 font-semibold"
                                                        type="button"
                                                        @click="livewire.emit('createItemSub', {{ $category->id }})">
                                                        New Subcategory
                                                    </button>

                                                    <button
                                                        class="border-t py-2 hover:bg-gray-50 cursor-pointer flex-1 flex justify-between px-3 font-semibold"
                                                        type="button"
                                                        @click="livewire.emit('editItemSub', {{ $child->id }})">
                                                        Edit
                                                    </button>
                                                    <button
                                                        class="border-t py-2 hover:bg-gray-50 cursor-pointer flex-1 flex justify-between px-3 font-semibold"
                                                        type="button"
                                                        @click="livewire.emit('deleteItemSub', {{ $child->id }})">
                                                        Delete
                                                    </button>
                                                </div>
                                            </x-slot:content>
                                        </x-context-menu>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="col-span-9">
            <x-sticky-table-wrapper>
                <thead class="bg-gray-50">
                    <tr class="divide-x">
                        <x-th width="80px">Sr. No</x-th>
                        <x-th width="80px" align="center">Item Code</x-th>
                        <x-th class="w-full">Item</x-th>
                        <x-th width="100px" align="center">Unit</x-th>
                        {{-- <x-th width="100px" align="center">Purchase Price</x-th> --}}
                        <x-th width="100px" align="center">Sales Price</x-th>
                        <x-th width="100px" align="center">Reorder</x-th>
                        <x-th width="80px" align="center">Current Qty</x-th>
                        <x-th width="200px"></x-th>

                    </tr>
                </thead>
                <tbody class="bg-white">
                    @foreach ($items as $index => $item)
                        <tr class="divide-x bg-white text-gray-900" wire:key="item_{{ $item->id }}">
                            <x-td-slim-with-align align="center">{{ $index + 1 }}</x-td-slim-with-align>
                            <x-td-slim-with-align align="center">{{ $item->item_code }}</x-td-slim-with-align>
                            <x-td>{{ $item->item_name }}</x-td>
                            <x-td-slim-with-align align="center">{{ $item->unit }}</x-td-slim-with-align>
                            {{-- <x-td align="right">{{ number_format($item->purchase_price, 0, '.', ',') }}</x-td> --}}
                            <x-td align="right">{{ number_format($item->sales_price, 0, '.', ',') }}</x-td>
                            <x-td-slim-with-align align="center">{{ $item->reorder }}</x-td-slim-with-align>
                            <x-td-slim-with-align align="center">
                                {{ $item->current_qty }}
                            </x-td-slim-with-align>
                            <x-td>
                                {{-- @can('update', $item) --}}
                                <button class="text-primary hover:text-blue-900" type="button"
                                    wire:click="$emit('editItem', {{ $item->id }})">Edit</button>
                                {{-- @endcan --}}

                                {{-- @can('delete', $item) --}}
                                <button class="ml-3 text-primary hover:text-blue-900" type="button"
                                    wire:click="$emit('deleteItem', {{ $item->id }})">Delete</button>
                                {{-- @endcan --}}
                            </x-td>
                        </tr>
                    @endforeach
                    {{-- <tr>
                        <td>
                            <div class="-mt-50" x-data="{
                                observe() {
                                    let observer = new IntersectionObserver((entries) => {
                                        entries.forEach(entry => {
                                            if (entry.isIntersecting) {
                                                @this.call('load')
                                            }
                                        })
                                    }, {
                                        root: null
                                    })

                                    observer.observe(this.$el)
                                }
                            }" x-init="observe"></div>
                        </td>
                    </tr> --}}
                </tbody>
            </x-sticky-table-wrapper>
        </div>
    </div>







    <livewire:live-item-create />
    <livewire:live-item-edit />
    <livewire:live-item-delete />
    <livewire:live-item-category-create />
    <livewire:live-item-category-edit />
    <livewire:live-item-category-delete />

    <livewire:live-item-sub-create />
    <livewire:live-item-sub-edit />
    <livewire:live-item-sub-delete />
</x-page-layout>
