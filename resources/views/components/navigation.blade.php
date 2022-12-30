<div wire:ignore class="flex-1 flex space-x-3">
    @can('viewAny', App\Models\Sale::class)
        <x-nav-link :href="route('home')" :active="request()->routeIs('home') || request()->routeIs('home.*')">Sales</x-nav-link>
        <x-nav-link :href="route('tablet.sale.create')" :active="request()->routeIs('tablet.sale.create') || request()->routeIs('tablet.sale.*')">Tablet Sales</x-nav-link>
    @endcan

    @can('viewAny', App\Models\Purchase::class)
        <x-nav-link :href="route('purchase.index')" :active="request()->routeIs('purchase.index') || request()->routeIs('purchase.*')">Purchases</x-nav-link>
    @endcan

    @can('viewAny', App\Models\Item::class)
        <x-nav-link :href="route('item.index')" :active="request()->routeIs('item.index') || request()->routeIs('item.*')">Items</x-nav-link>
    @endcan

    @can('viewAny', App\Models\Customer::class)
        <x-nav-link :href="route('customer.index')" :active="request()->routeIs('customer.index')">Customers</x-nav-link>
    @endcan

    @can('viewAny', App\Models\Supplier::class)
        <x-nav-link :href="route('supplier.index')" :active="request()->routeIs('supplier.index')">Suppliers</x-nav-link>
    @endcan

    @can('viewAny', App\Models\SalesCreditSettle::class)
        <x-nav-link :href="route('credit.index')" :active="request()->routeIs('credit.index')">Credits</x-nav-link>
    @endcan

    @can('viewAny', App\Models\Expense::class)
        <x-nav-link :href="route('expense.index')" :active="request()->routeIs('expense.index') || request()->routeIs('expense.*')">Expenses</x-nav-link>
    @endcan

    @can('viewAny', App\Models\StockOut::class)
        <x-nav-link :href="route('stockout.index')" :active="request()->routeIs('stockout.index') || request()->routeIs('stockout.*')">Stockouts</x-nav-link>
    @endcan

    @can('view reports')
        <x-nav-link :href="route('report.sales-detail')" :active="request()->routeIs('report.sales-detail') || request()->routeIs('report.*')">Reports</x-nav-link>
    @endcan

    @can('viewAny', App\Models\User::class)
        <x-nav-link :href="route('user.index')" :active="request()->routeIs('user') || request()->routeIs('user.*')">Users</x-nav-link>
    @endcan
    
    <livewire:database-download />
</div>

<div class="ml-4 flex items-center md:ml-6">
    <!-- Profile dropdown -->
    <x-profile-dropdown>
        <button type="button" wire:click="$emit('changePassword', '{{ auth()->id() }}')"
                class="w-full text-left px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
            Change Password
        </button>

        @can('edit store')
            <button type="button"
                    @click="$wire.emit('changeStoreSetting'); open = false"
                    class="w-full text-left px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
                Store Setting
            </button>

            <button type="button"
                    @click="$wire.emit('changePrintSetting'); open = false"
                    class="w-full text-left px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
                Printer Setting
            </button>
        @endcan

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-dropdown-link
                             role="menuitem"
                             tabindex="-1"
                             :href="route('logout')"
                             onclick="event.preventDefault();
														this.closest('form').submit();">
                {{ __('Sign Out') }}
            </x-dropdown-link>
        </form>
    </x-profile-dropdown>
</div>
