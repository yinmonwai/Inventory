<x-desktop-sidebar-section title="">
    <div wire:ignore class="space-y-5">
        {{-- @can('view any users') --}}
        <x-nav-sidebar-link :href="route('user.index')" :active="request()->routeIs('user.index')">Users</x-nav-sidebar-link>
        {{-- @endcan
        @can('view roles') --}}
        <x-nav-sidebar-link :href="route('user.role-permission.index')" :active="request()->routeIs('user.role-permission.index')">Roles & Permissions</x-nav-sidebar-link>
        {{-- @endcan --}}
    </div>
</x-desktop-sidebar-section>
