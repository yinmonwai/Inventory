<x-desktop-sidebar-section title="">
    <div wire:ignore class="space-y-5">
        <x-nav-sidebar-link :href="route('tablet.sale.create')" :active="request()->routeIs('tablet.sale.create')">Tablet Sales</x-nav-sidebar-link>
        {{-- <x-nav-sidebar-link :href="route('item.category.index')" :active="request()->routeIs('item.category.index')">Item Categories</x-nav-sidebar-link> --}}
    </div>
</x-desktop-sidebar-section>
