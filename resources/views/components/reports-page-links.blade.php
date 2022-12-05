<x-desktop-sidebar-section title="">
    <div wire:ignore class="space-y-5">
        @can('view reports')
            {{-- <x-nav-sidebar-link :href="route('report.dashboard')" :active="request()->routeIs('report.dashboard')">Dashboard</x-nav-sidebar-link> --}}
            <x-nav-sidebar-link :href="route('report.sales-detail')" :active="request()->routeIs('report.sales-detail')">Sales Detail</x-nav-sidebar-link>
            <x-nav-sidebar-link :href="route('report.sales-summary')" :active="request()->routeIs('report.sales-summary')">Sales Summary</x-nav-sidebar-link>
            <x-nav-sidebar-link :href="route('report.purchase-detail')" :active="request()->routeIs('report.purchase-detail')">Purchase Detail</x-nav-sidebar-link>
            <x-nav-sidebar-link :href="route('report.purchase-summary')" :active="request()->routeIs('report.purchase-summary')">Purchase Summary</x-nav-sidebar-link>
            <x-nav-sidebar-link :href="route('report.expense-by-type')" :active="request()->routeIs('report.expense-by-type')">Expense by Type</x-nav-sidebar-link>
            <x-nav-sidebar-link :href="route('report.expense-detail')" :active="request()->routeIs('report.expense-detail')">Expense Detail</x-nav-sidebar-link>
            <x-nav-sidebar-link :href="route('report.expense-summary')" :active="request()->routeIs('report.expense-summary')">Expense Summary</x-nav-sidebar-link>
            <x-nav-sidebar-link :href="route('report.profit-summary')" :active="request()->routeIs('report.profit-summary')">Profit Summary</x-nav-sidebar-link>
            <x-nav-sidebar-link :href="route('report.credit-receivable-summary')" :active="request()->routeIs('report.credit-receivable-summary')">Credit Receivable Summary</x-nav-sidebar-link>
            <x-nav-sidebar-link :href="route('report.credit-payable-summary')" :active="request()->routeIs('report.credit-payable-summary')">Credit Payable Summary</x-nav-sidebar-link>
        @endcan
    </div>
</x-desktop-sidebar-section>
