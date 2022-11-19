<x-modal wire:model="show" size="md">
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
            wire:click="$emit('apply')" wire:loading.attr="disabled">
            Confirm
        </button>
    </x-slot>
</x-modal>
