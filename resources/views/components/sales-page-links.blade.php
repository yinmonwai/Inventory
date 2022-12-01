<x-desktop-sidebar-section title="">
    <div wire:ignore class="space-y-5">
        @can('viewAny', App\Models\Sale::class)
            <x-nav-sidebar-link :href="route('home')" :active="request()->routeIs('home')">Sales</x-nav-sidebar-link>
        @endcan
    </div>
</x-desktop-sidebar-section>
