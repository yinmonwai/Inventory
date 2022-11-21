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
                    {{-- @can('create', App\Models\Item::class) --}}
                    <button
                        class="inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto"
                        @click="$wire.emit('createItem', itemMainId, itemSubId)" type="button">
                        Add Item
                    </button>
                    {{-- @endcan --}}

                    <button
                        class="ml-3 gap-2 inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto disabled:bg-primary/40"
                        wire:click="export" type="button" wire:loading.attr="disabled" wire:target="export">
                        Export
                        <svg class="w-6 h-6" wire:loading.remove wire:target="export" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 110.037 107.5">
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
                        <x-loading class="w-6 h-6" wire:loading wire:target="export" />
                    </button>

                    {{-- @can('viewAny', App\Models\Item::class) --}}
                    <button
                        class="ml-3 gap-2 inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto disabled:bg-primary/40"
                        @click="$wire.print().then(open)" type="button" wire:loading.attr="disabled"
                        wire:target="print">
                        Print
                        <svg class="w-6 h-6" wire:loading.remove wire:target="print" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 64 64">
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
                        <x-loading class="w-6 h-6" wire:loading wire:target="print" />
                    </button>
                    {{-- @endcan --}}
                </div>
            </x-content-header-section>
        </div>


        <div class="col-span-3 border overflow-y-auto relative rounded-xl shadow-md p-3"
            style="height: calc(100vh - 175px)">
            <div class="text-sm">
                <ul class="flex flex-col space-y-0.5">
                    <li>
                        <label
                            class="px-2 py-2 cursor-pointer w-full flex justify-between rounded-md"
                            :class="itemMainId ? 'opacity-60' : 'text-primary font-bold bg-primary/20 pointer-events-none'">
                            <input class="hidden" type="radio" name="item_main" value=""
                                wire:model="itemMainId">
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
                                    <svg class="w-3 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                        fill="currentColor" :class="show ? 'rotate-90' : ''">
                                        <path
                                            d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z" />
                                    </svg>
                                </button>
                                <x-context-menu>
                                    <x-slot:trigger>
                                        <label class="pr-2 py-2 cursor-pointer flex-1 flex justify-between"
                                            :class="{ 'pointer-events-none': itemMainId == {{ $item_main->id }} && !itemSubId }"
                                            wire:click="resetItemSubId">
                                            <input class="hidden" type="radio" name="item_main"
                                                value="{{ $item_main->id }}" wire:model="itemMainId">
                                            <span>{{ $item_main->item_main_name }}</span>
                                            <span>{{ $item_main->items_count }}</span>
                                        </label>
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
                                                @click="livewire.emit('createItemSub', {{ $item_main->id }})">
                                                New Subcategory
                                            </button>

                                            <button
                                                class="border-t py-2 hover:bg-gray-50 cursor-pointer flex-1 flex justify-between px-3 font-semibold"
                                                type="button"
                                                @click="livewire.emit('editItemMain', {{ $item_main->id }})">
                                                Edit
                                            </button>
                                            <button
                                                class="border-t py-2 hover:bg-gray-50 cursor-pointer flex-1 flex justify-between px-3 font-semibold"
                                                type="button"
                                                @click="livewire.emit('deleteItemMain', {{ $item_main->id }})">
                                                Delete
                                            </button>
                                        </div>
                                    </x-slot:content>
                                </x-context-menu>
                            </div>

                            <ul class="ml-3.5 my-2 border-l-2 pl-2 flex flex-col space-y-0.5" x-show="show">
                                @foreach ($item_main->itemSubs as $item_sub)
                                    <li class="rounded-md" wire:key="sub_{{ $item_sub->id }}"
                                        :class="itemSubId == {{ $item_sub->id }} ?
                                            'bg-primary/10 text-primary font-bold pointer-events-none' :
                                            'opacity-60'">
                                        <x-context-menu>
                                            <x-slot:trigger>
                                                <label
                                                    class="cursor-pointer flex justify-between flex-1 px-2 py-1.5 w-full font-semibold">
                                                    <input class="hidden" type="radio" name="item_sub"
                                                        value="{{ $item_sub->id }}" wire:model="itemSubId">
                                                    <span
                                                        :class="{ 'text-secondary': itemSubId == {{ $item_sub->id }} }">{{ $item_sub->item_sub_name }}</span>
                                                    <span>{{ $item_sub->items_count }}</span>
                                                </label>
                                            </x-slot:trigger>
                                            <x-slot:content>
                                                <div
                                                    class="bg-white w-52 rounded-lg border flex flex-col overflow-hidden">
                                                    <button
                                                        class="py-2 hover:bg-gray-50 cursor-pointer flex-1 flex justify-between px-3 font-semibold"
                                                        type="button"
                                                        @click="livewire.emit('createItem', {{ $item_main->id }}, {{ $item_sub->id }})">
                                                        Add Item
                                                    </button>

                                                    <button
                                                        class="py-2 hover:bg-gray-50 cursor-pointer flex-1 flex justify-between px-3 font-semibold"
                                                        type="button"
                                                        @click="livewire.emit('createItemSub', {{ $item_main->id }})">
                                                        New Subcategory
                                                    </button>

                                                    <button
                                                        class="border-t py-2 hover:bg-gray-50 cursor-pointer flex-1 flex justify-between px-3 font-semibold"
                                                        type="button"
                                                        @click="livewire.emit('editItemSub', {{ $item_sub->id }})">
                                                        Edit
                                                    </button>
                                                    <button
                                                        class="border-t py-2 hover:bg-gray-50 cursor-pointer flex-1 flex justify-between px-3 font-semibold"
                                                        type="button"
                                                        @click="livewire.emit('deleteItemSub', {{ $item_sub->id }})">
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

        <div class="col-span-9 relative flex">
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
            <div class="contents" wire:loading wire:target="itemMainId,itemSubId,resetItemSubId">
                <div class="absolute inset-0 bg-black/5 grid place-items-center">
                    <x-loading class="w-12 h-12" />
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
