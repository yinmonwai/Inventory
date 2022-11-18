<div>
    @isset($label)
        <label class="text-base mb-2 font-medium text-gray-900 inline-block">{{ $label }}</label>
    @endisset
    <fieldset class="">
        <div class="space-y-4 sm:flex sm:items-center sm:space-y-0 sm:space-x-10">
            {{ $slot }}
        </div>
    </fieldset>
</div>
