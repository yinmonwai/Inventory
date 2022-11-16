<header class="text-center">
    <div>
        <p class="text-xl font-semibold">{{ ucwords(app('Store')->store_name) }}</p>
        @if (app('Store')->is_visible)
            <p style="padding-top: -20px; width: 60%; margin: auto" class="text-xs">
                {{ app('Store')->address . '.' }}
                {{ isset(app('Store')->phone) ? ' Phone: ' . app('Store')->phone : '' }}
            </p>
        @endif
    </div>
</header>
