<x-desktop-sidebar-section title="">
    <div wire:ignore class="space-y-5">
        @can('viewAny', App\Models\Customer::class)
            <x-nav-sidebar-link :href="route('customer.index')" :active="request()->routeIs('customer.index')">Customers</x-nav-sidebar-link>
        @endcan
    </div>
</x-desktop-sidebar-section>
