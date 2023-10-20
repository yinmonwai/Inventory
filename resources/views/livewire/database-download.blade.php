<div class="contents">
    @can('download database')
        <button type="button"
            tabindex="-1"
            class="!ml-auto inline-flex items-center justify-center self-center rounded-md border border-transparent bg-primary px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 sm:w-auto"
            wire:click="downloadDatabase">
            Download Database
        </button>
    @endcan
</div>
