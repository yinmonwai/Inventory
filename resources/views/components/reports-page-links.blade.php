<x-desktop-sidebar-section title="">
    <div wire:ignore class="space-y-5">
        {{-- <x-nav-sidebar-link :href="route('report.dashboard')" :active="request()->routeIs('report.dashboard')">Dashboard</x-nav-sidebar-link> --}}
        <x-nav-sidebar-link :href="route('report.sales-detail')" :active="request()->routeIs('report.sales-detail')">Sales Detail</x-nav-sidebar-link>
        <x-nav-sidebar-link :href="route('report.sales-summary')" :active="request()->routeIs('report.sales-summary')">Sales Summary</x-nav-sidebar-link>
        <x-nav-sidebar-link :href="route('report.expense-details')" :active="request()->routeIs('report.expense-details')">Expense Detail</x-nav-sidebar-link>
        <x-nav-sidebar-link :href="route('report.expense-summary')" :active="request()->routeIs('report.expense-summary')">Expense Summary</x-nav-sidebar-link>
    </div>
</x-desktop-sidebar-section>
