<x-page-layout>
    <x-slot:staticSidebarContent>
        <x-items-page-links />

    </x-slot:staticSidebarContent>

    <div class="grid grid-cols-12 gap-x-4" x-data="{
        itemMainId: @entangle('itemMainId'),
        itemSubId: @entangle('itemSubId'),
    }">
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
                    @can('create', App\Models\Item::class)
                        <button
                                class="inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto"
                                type="button" @click="$wire.emit('createItem', itemMainId, itemSubId)">
                            Add Item
                        </button>
                    @endcan

                    <x-export-button></x-export-button>
                    <x-print-button></x-print-button>
                </div>
            </x-content-header-section>
        </div>


        <div class="relative col-span-3 overflow-y-auto rounded-xl border p-3 shadow-md"
             style="height: calc(100vh - 175px)">
            <div class="text-sm">
                <ul class="flex flex-col space-y-0.5">
                    <li>
                        <label class="flex w-full justify-between rounded-md px-2 py-2"
                               :class="!itemMainId ? 'text-primary font-bold bg-primary/20' : 'opacity-60 cursor-pointer'">
                            <input class="hidden" type="radio" name="item_main" value="" wire:model="itemMainId"
                                   wire:click="resetItemSubId" :disabled="!itemMainId">
                            <span>All</span>
                            <span>{{ $allCount }}</span>
                        </label>

                    </li>

                    @foreach ($itemMains as $item_main)
                        <li wire:key="main_{{ $item_main->id }}" x-data="{
                            show: false,
                        }">
                            <div class="flex items-center rounded-md"
                                 :class="itemMainId == {{ $item_main->id }} ?
                                     (itemSubId ? 'bg-primary/5' : 'bg-primary/10') +
                                     ' text-primary font-bold' :
                                     'opacity-60'">
                                <button class="px-2.5 py-1.5" @click="show = !show">
                                    <svg class="h-4 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                         fill="currentColor" :class="show ? 'rotate-90' : ''">
                                        <path
                                              d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z" />
                                    </svg>
                                </button>
                                <x-context-menu>
                                    <x-slot:trigger>
                                        <label class="flex flex-1 justify-between py-2 pr-2"
                                               :class="{ 'cursor-pointer': itemMainId != {{ $item_main->id }} || itemSubId }">
                                            <input class="hidden" type="radio" name="item_main"
                                                   value="{{ $item_main->id }}" wire:model="itemMainId"
                                                   wire:click="resetItemSubId"
                                                   :disabled="!(itemMainId != {{ $item_main->id }} || itemSubId)">
                                            <span>{{ $item_main->item_main_name }}</span>
                                            <span>{{ $item_main->items_count }}</span>
                                        </label>
                                    </x-slot:trigger>
                                    <x-slot:content>
                                        <div class="flex w-52 flex-col overflow-hidden rounded-lg border bg-white">
                                            @can('create', App\Models\ItemMain::class)
                                                <button
                                                        class="flex flex-1 cursor-pointer justify-between py-2 px-3 font-semibold hover:bg-gray-50"
                                                        type="button" @click="livewire.emit('createItemMain')">
                                                    New Category
                                                </button>

                                                <button
                                                        class="flex flex-1 cursor-pointer justify-between py-2 px-3 font-semibold hover:bg-gray-50"
                                                        type="button"
                                                        @click="livewire.emit('createItemSub', {{ $item_main->id }})">
                                                    New Subcategory
                                                </button>
                                            @endcan

                                            @can('update', $item_main)
                                                <button
                                                        class="flex flex-1 cursor-pointer justify-between border-t py-2 px-3 font-semibold hover:bg-gray-50"
                                                        type="button"
                                                        @click="livewire.emit('editItemMain', {{ $item_main->id }})">
                                                    Edit
                                                </button>
                                            @endcan

                                            @can('delete', $item_main)
                                                <button
                                                        class="flex flex-1 cursor-pointer justify-between border-t py-2 px-3 font-semibold hover:bg-gray-50"
                                                        type="button"
                                                        @click="livewire.emit('deleteItemMain', {{ $item_main->id }})">
                                                    Delete
                                                </button>
                                            @endcan
                                        </div>
                                    </x-slot:content>
                                </x-context-menu>
                            </div>

                            <ul class="my-2 ml-3.5 flex flex-col space-y-0.5 border-l-2 pl-2" x-show="show">
                                @foreach ($item_main->itemSubs as $item_sub)
                                    <li wire:key="sub_{{ $item_sub->id }}">
                                        <x-context-menu>
                                            <x-slot:trigger>
                                                <label
                                                       :class="itemSubId == {{ $item_sub->id }} ?
                                                           'bg-primary/10 text-primary font-bold' :
                                                           'opacity-60 cursor-pointer'"
                                                       class="flex w-full flex-1 justify-between rounded-md px-2 py-1.5 font-semibold">
                                                    <input class="hidden" type="radio" name="item_sub"
                                                           value="{{ $item_sub->id }}" wire:model="itemSubId">
                                                    <span
                                                          :class="{ 'text-secondary': itemSubId == {{ $item_sub->id }} }">{{ $item_sub->item_sub_name }}</span>
                                                    <span>{{ $item_sub->items_count }}</span>
                                                </label>
                                            </x-slot:trigger>
                                            <x-slot:content>
                                                <div
                                                     class="flex w-52 flex-col overflow-hidden rounded-lg border bg-white">
                                                    @can('create', App\Models\Item::class)
                                                        <button
                                                                class="flex flex-1 cursor-pointer justify-between py-2 px-3 font-semibold hover:bg-gray-50"
                                                                type="button"
                                                                @click="livewire.emit('createItem', {{ $item_main->id }}, {{ $item_sub->id }})">
                                                            Add Item
                                                        </button>
                                                    @endcan

                                                    @can('create', App\Models\ItemMain::class)
                                                        <button
                                                                class="flex flex-1 cursor-pointer justify-between py-2 px-3 font-semibold hover:bg-gray-50"
                                                                type="button"
                                                                @click="livewire.emit('createItemSub', {{ $item_main->id }})">
                                                            New Subcategory
                                                        </button>
                                                    @endcan

                                                    @can('edit category')
                                                        <button
                                                                class="flex flex-1 cursor-pointer justify-between border-t py-2 px-3 font-semibold hover:bg-gray-50"
                                                                type="button"
                                                                @click="livewire.emit('editItemSub', {{ $item_sub->id }})">
                                                            Edit
                                                        </button>
                                                    @endcan
                                                    @can('delete category')
                                                        <button
                                                                class="flex flex-1 cursor-pointer justify-between border-t py-2 px-3 font-semibold hover:bg-gray-50"
                                                                type="button"
                                                                @click="livewire.emit('deleteItemSub', {{ $item_sub->id }})">
                                                            Delete
                                                        </button>
                                                    @endcan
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

        <div class="relative col-span-9 flex">
            <x-sticky-table-wrapper class="flex-1">
                <thead class="bg-gray-50">
                    <tr class="divide-x">
                        <x-th width="80px">Sr. No</x-th>
                        <x-th width="80px" align="center">Item Code</x-th>
                        <x-th width="100px">Item</x-th>
                        <x-th width="100px" align="left">Category</x-th>
                        <x-th width="80" align="center">Sales Price</x-th>
                        <x-th width="80" align="center">Reorder</x-th>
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
                            <x-td-slim-with-align>
                                {{ $item->itemSub->itemMain->item_main_name }}
                                -
                                {{ $item->itemSub->item_sub_name }}
                            </x-td-slim-with-align>
                            <x-td align="right">{{ number_format($item->sales_price, 0, '.', ',') }}</x-td>
                            <x-td-slim-with-align align="center">{{ $item->reorder }}</x-td-slim-with-align>
                            <x-td-slim-with-align align="center">
                                {{ $item->current_qty }}
                            </x-td-slim-with-align>
                            <x-td>
                                @can('update', $item)
                                    <button class="text-primary hover:text-blue-900" type="button"
                                            wire:click="$emit('editItem', {{ $item->id }})">Edit</button>
                                @endcan

                                @can('delete', $item)
                                    <button class="ml-3 text-primary hover:text-blue-900" type="button"
                                            wire:click="$emit('deleteItem', {{ $item->id }})">Delete</button>
                                @endcan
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
            <div class="contents" wire:loading wire:target="itemMainId,itemSubId,resetItemSubId">
                <div class="absolute inset-0 grid place-items-center bg-black/5">
                    <x-loading class="h-12 w-12" />
                </div>
            </div>
        </div>
    </div>







    <livewire:item.create />
    <livewire:item.edit />
    <livewire:item.delete />
    <livewire:item-main.create />
    <livewire:item-main.edit />
    <livewire:item-main.delete />

    <livewire:item-sub.create />
    <livewire:item-sub.edit />
    <livewire:item-sub.delete />
</x-page-layout>
