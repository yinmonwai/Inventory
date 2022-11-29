<x-modal wire:model="showPrinterSetupModal" size="sm">
    @isset($showPrinterSetupModal)
        <x-slot name="modalHeader">
            <h1 class="text-2xl font-semibold">
                Print Setting
            </h1>
        </x-slot>

        <div class="text-gray-700">
            <div class="mt-4 grid grid-cols-1 space-y-4">
                <x-inline-radio-wrapper label="Select a Paper Size">
                    <x-inline-radio-with-label wire:model="store.is_slip_printer" value="0" for="viewType_daily" label="A4" />
                    <x-inline-radio-with-label wire:model="store.is_slip_printer" value="1" for="viewType_monthly" label="Slip" />
                </x-inline-radio-wrapper>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <x-slot name="modalAction">
            <button wire:click="update"
                    class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                Update
            </button>
        </x-slot>
    @endisset
</x-modal>
