<li {{ $attributes->whereStartsWith('x-') }} {{ $attributes->whereStartsWith('wire') }}class="relative hover:bg-gray-100 focus-within:outline-none focus-within:bg-yellow-200 focus-within:text-gray-900 cursor-default select-none py-2 px-4 text-gray-900" id="option-0" role="option" tabindex="-1">
    <span class="block truncate">
        {{ $slot }}
    </span>
</li>
