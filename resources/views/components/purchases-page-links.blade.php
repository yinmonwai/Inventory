<x-desktop-sidebar-section title="">
    <div wire:ignore class="space-y-5">
        @can('viewAny', App\Models\Purchase::class)
            <x-nav-sidebar-link :href="route('purchase.index')" :active="request()->routeIs('purchase.index')">Purchases</x-nav-sidebar-link>
        @endcan
    </div>
</x-desktop-sidebar-section>
