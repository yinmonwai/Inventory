<div x-data="{ showOffCanvasMenu: false, showDropDownMenu: false, showDesktopSidebar: $persist(true) }">

    {{-- Mobile off Canvas Menu --}}
    <div
        x-cloak
        x-show="showOffCanvasMenu"
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="relative z-40 md:hidden" role="dialog" aria-modal="true">

        <div class="fixed inset-0 bg-gray-600 bg-opacity-75"></div>

        <div
            x-show="showOffCanvasMenu"
            x-transition:enter="transition ease-in-out duration-300 transform"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in-out duration-300 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-0 z-40 flex">

            <div
                @click.outside="showOffCanvasMenu = false"
                x-show="showOffCanvasMenu"
                x-transition:enter="ease-in-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in-out duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="relative flex w-full max-w-xs flex-1 flex-col bg-primary pb-4">
                <div class="absolute right-0 top-0 -mr-12 pt-2">
                    <button
                        @click="showOffCanvasMenu = false"
                        type="button"
                        class="ml-1 flex h-10 w-10 items-center justify-center rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                        <span class="sr-only">Close sidebar</span>
                        <!-- Heroicon name: outline/x -->
                        <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex h-16 flex-shrink-0 items-center justify-center px-4">
                    <h1 class="text-lg text-white">{{ config('app.name') }}</h1>
                    {{-- <h1 class="text-white text-lg">{{ app('Store')->store_name }}</h1> --}}
                </div>

                <div class="my-6 h-0 flex-1 overflow-y-auto">
                    <div class="space-y-1 px-2">
                        @if (isset($staticSidebarContent))
                            {{ $staticSidebarContent }}
                        @else
                            <h1>Default Content</h1>
                        @endif
                    </div>
                </div>
            </div>

            <div class="w-14 flex-shrink-0" aria-hidden="true">
                <!-- Dummy element to force sidebar to shrink to fit close icon -->
            </div>
        </div>
    </div>
    {{-- End of Mobile off Canvas Menu --}}




    <!-- Static sidebar for desktop -->
    <div x-cloak x-show="showDesktopSidebar" class="hidden bg-primary md:fixed md:inset-y-0 md:flex md:w-64 md:flex-col">
        <!-- Sidebar component, swap this element with another sidebar if you like -->
        <div class="flex h-16 flex-shrink-0 items-center justify-center px-4 py-3">
            <h1 class="text-lg font-normal text-white">{{ config('app.name') }}</h1>
            {{-- <h1 class="text-white text-lg text-center font-normal">{{ app('Store')->store_name }}</h1> --}}
        </div>

        <div class="flex flex-grow flex-col overflow-y-auto">
            <div class="flex flex-1 flex-col py-3">
                <div class="flex-1 px-2 pb-4">
                    @if (isset($staticSidebarContent))
                        {{ $staticSidebarContent }}
                    @else
                        <h1>Default Content</h1>
                    @endif
                </div>
            </div>
        </div>
    </div>
    {{-- End of Static sidebar for desktop --}}





    {{-- Right Side Content --}}
    <div x-cloak :class="showDesktopSidebar ? 'md:pl-64' : ''" class="flex flex-1 flex-col">
        {{-- Navbar --}}
        <div class="sticky top-0 z-50 flex h-14 flex-shrink-0 bg-white shadow">
            <button
                @click="showOffCanvasMenu = true"
                type="button"
                class="border-r border-gray-200 px-4 text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500 md:hidden">
                <span class="sr-only">Open sidebar</span>
                <!-- Heroicon name: outline/menu-alt-2 -->
                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
                </svg>
            </button>

            <button
                @click="showDesktopSidebar = !showDesktopSidebar"
                tabindex="-1"
                class="hidden border-r border-gray-200 px-4 text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary md:inline-block">
                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
                </svg>
            </button>

            <div class="flex flex-1 justify-between px-4 md:px-8">
                <x-navigation></x-navigation>
            </div>
        </div>
        {{-- End of Navbar --}}



        {{-- Main Content --}}
        <main>
            <div class="relative mx-auto max-w-full px-4 py-6 sm:px-6 md:px-8">
                {{ $slot }}


                {{-- Shared Components --}}
                <livewire:setting.user-password />
                <livewire:store.edit />
                <livewire:setting.printer />


                {{-- Notifaction Toaster --}}
                <x-success-notification />
                <x-failure-notification />
            </div>
        </main>
        {{-- End of Main Content --}}


    </div>
    {{-- End of Right Side Content --}}
</div>
