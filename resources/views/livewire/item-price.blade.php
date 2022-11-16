<div class="contents" x-data="{
    value: @js($value),
    type: @js($type)
}" x-init="nf = new Intl.NumberFormat();
format = v => nf.format(v.toFixed())
by = {
    amount: v => +value,
    percent: v => v * +value * .01
};
change = v => by[type](v);
calc = v => v + change(v);">
    <x-page-layout>
        <x-slot:staticSidebarContent>
            <x-items-page-links />
        </x-slot:staticSidebarContent>

        <x-content-header-section>
            <div class="grid grid-cols-6 gap-x-4">
                <x-form-select-comp class="col-span-2" label="Category" wire:model="itemMainId" :options="$itemMains"
                    blankOption="All" for="itemMainId" optionValue="id" optionDisplay="item_main_name" />

                <x-form-select-comp class="col-span-2" label="Subcategory" wire:model="itemSubId" :options="$itemSubs"
                    for="itemSubId" optionValue="id" :isDisabled="!$itemMainId" :blankOption="$itemMainId ? 'All' : ''"
                    optionDisplay="item_sub_name" />

                <div class="mt-auto overflow-hidden flex rounded-md border">
                    @foreach ($types as $type)
                        <div wire:key="type_{{$type}}" class="contents">
                            <input class="hidden peer" id="type_{{ $type }}" x-model="type" type="radio"
                                name="type" value="{{ $type }}" wire:model.defer="type" />
                            <label
                                class="text-sm peer-checked:bg-primary peer-checked:text-white peer-checked:cursor-default cursor-pointer px-3 py-2"
                                for="type_{{ $type }}">
                                {{ ucfirst($type) }}
                            </label>
                        </div>
                    @endforeach

                </div>
                <x-form-number-input-comp class="w-32" x-model="value" wire:loading.attr="disabled"
                    wire:model.defer="value" for="value" label="Value*" />

            </div>
            <button
                class="mt-auto inline-flex items-center justify-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto"
                wire:click="apply" type="button" wire:loading.attr="disabled">
                Apply
            </button>
        </x-content-header-section>

        <x-sticky-table-wrapper style="max-height: calc(100vh - 200px)">
            <thead class="bg-gray-50">
                <tr class="divide-x">
                    <x-th>Sr. No</x-th>
                    <x-th>Item Code</x-th>
                    <x-th>Item</x-th>
                    <x-th-slim-with-align align="right">Sales Price (Current)</x-th-slim-with-align>
                    <x-th-slim-with-align align="right">Change Amount</x-th-slim-with-align>
                    <x-th-slim-with-align align="right">Sales Price (After)</x-th-slim-with-align>
                </tr>
            </thead>
            <tbody class="bg-white">
                @foreach ($items as $item)
                    <tr wire:key="item_{{$item->id}}" class="divide-x bg-white text-gray-900">
                        <x-td-slim-with-align align="center">
                            {{ $loop->index + 1 }}
                        </x-td-slim-with-align>
                        <x-td-slim-with-align align="center">
                            {{ $item->item_code }}
                        </x-td-slim-with-align>
                        <x-td>
                            {{ $item->item_name }}
                        </x-td>
                        <x-td-slim-with-align align="right">
                            {{ number_format($item->sales_price, 0, '.', ',') }}
                        </x-td-slim-with-align>
                        <x-td-slim-with-align align="right">
                            <span x-text="format(change({{ $item->sales_price }}))" />
                        </x-td-slim-with-align>
                        <x-td-slim-with-align align="right">
                            <span x-text="format(calc({{ $item->sales_price }}))" />
                        </x-td-slim-with-align>
                    </tr>
                @endforeach
            </tbody>
        </x-sticky-table-wrapper>
    </x-page-layout>

    <x-modal wire:model="showChangeModal" size="md">
        <x-slot name="modalHeader">
            <h1 class="text-2xl font-semibold">
                Change Prices for Shown Products
            </h1>
        </x-slot>

        <div class="text-gray-700">
            <p class="text-base font-semibold">
                Are you sure you want to change the prices of all products shown?
            </p>
        </div>

        <x-slot name="modalAction">
            <button
                class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary"
                wire:click="confirmApply"
                wire:loading.attr="disabled">
                Confirm
            </button>
        </x-slot>
    </x-modal>
</div>
