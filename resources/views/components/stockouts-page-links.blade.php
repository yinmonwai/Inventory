<x-desktop-sidebar-section title="">
    <div wire:ignore class="space-y-5">
        @can('viewAny', App\Models\StockOut::class)
            <x-nav-sidebar-link :href="route('stockout.index')" :active="request()->routeIs('stockout.index')">Stockouts</x-nav-sidebar-link>
        @endcan
    </div>
</x-desktop-sidebar-section>
