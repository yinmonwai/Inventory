<x-desktop-sidebar-section title="">
    <div wire:ignore class="space-y-5">
        @can('viewAny', App\Models\Item::class)
            <x-nav-sidebar-link :href="route('item.index')" :active="request()->routeIs('item.index')">Items</x-nav-sidebar-link>
        @endcan

        @can('view categories')
            <x-nav-sidebar-link :href="route('item.category.index')" :active="request()->routeIs('item.category.index')">Item Categories</x-nav-sidebar-link>
        @endcan

        @can('edit item')
            <x-nav-sidebar-link :href="route('item.price.index')" :active="request()->routeIs('item.price.index')">Item Prices</x-nav-sidebar-link>
        @endcan
    </div>
</x-desktop-sidebar-section>
