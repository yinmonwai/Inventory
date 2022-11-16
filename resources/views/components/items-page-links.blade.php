<x-desktop-sidebar-section title="">
    <div wire:ignore class="space-y-5">
        <x-nav-sidebar-link :href="route('item.index')" :active="request()->routeIs('item.index')">Items</x-nav-sidebar-link>
        <x-nav-sidebar-link :href="route('item.category.index')" :active="request()->routeIs('item.category.index')">Item Categories</x-nav-sidebar-link>
        <x-nav-sidebar-link :href="route('item.price.index')" :active="request()->routeIs('item.price.index')">Item Prices</x-nav-sidebar-link>
    </div>
</x-desktop-sidebar-section>
