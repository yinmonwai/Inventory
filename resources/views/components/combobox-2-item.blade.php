<li {{ $attributes->whereStartsWith('x-') }} {{ $attributes->whereStartsWith('wire') }}class="relative hover:bg-gray-200 hover:text-black focus-within:outline-none focus-within:bg-primary focus-within:text-white cursor-default select-none py-2 px-4 text-gray-900" id="option-0" role="option" tabindex="-1">
    <span class="block truncate">
        {{ $slot }}
    </span>
</li>
