<x-modal wire:model="showPcsDeleteModal" size="md">
    @if ($showPcsDeleteModal)
        <x-slot name="modalHeader">
            <h1 class="text-2xl font-semibold">
                Delete Purchase Credit Payment - Supplier: {{ $purchaseCreditSettle->supplier?->supplier_name }}
            </h1>
        </x-slot>

        <div class="text-gray-700">
            <p class="text-base font-semibold">
                Are you sure you want to delete this Purchase Credit Payment?
            </p>
            <p class="text-sm max-w-xs mt-1">
                This action will delete the record from the database and is irreversible.
            </p>
        </div>

        <x-slot name="modalAction">
            <button wire:click="delete"
                    class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                Delete
            </button>
        </x-slot>
    @endif
</x-modal>
