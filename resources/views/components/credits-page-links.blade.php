<x-desktop-sidebar-section title="">
    <div wire:ignore class="space-y-5">
        @can('viewAny', App\Models\SalesCreditSettle::class)
            <x-nav-sidebar-link :href="route('credit.index')" :active="request()->routeIs('credit.index')">Sales Credit Settle</x-nav-sidebar-link>
            <x-nav-sidebar-link :href="route('credit.payable.index')" :active="request()->routeIs('credit.payable.index')">Purchase Credit Settle</x-nav-sidebar-link>
        @endcan
    </div>
</x-desktop-sidebar-section>
