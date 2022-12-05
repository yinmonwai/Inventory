<x-desktop-sidebar-section title="">
    <div wire:ignore class="space-y-5">
        {{-- @can('viewAny', App\Models\Customer::class) --}}
        <x-nav-sidebar-link :href="route('credit.index')" :active="request()->routeIs('credit.index')">Credit Receivables</x-nav-sidebar-link>
        <x-nav-sidebar-link :href="route('credit.index')" :active="request()->routeIs('credit.payable.index')">Credit Payable</x-nav-sidebar-link>
        {{-- @endcan --}}
    </div>
</x-desktop-sidebar-section>
