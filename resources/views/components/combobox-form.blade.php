@props(['label', 'for', 'isDisabled' => false])

<div x-data="{
    isDisabled: '{{ $isDisabled }}',

    show: false,

    toggle() {
        {{-- if (this.isDisabled && !this.show) return; --}}

        if (this.show) {
            return this.close()
        }

        this.$refs.input.focus()

        this.show = true
    },

    close(focusAfter) {
        this.show = false

        focusAfter && focusAfter.focus()
    },
}"
    {{ $attributes->only('class') }}
    @focusin.window="! $refs.results.contains($event.target) && close()"
    @keydown.escape.prevent.stop="close($refs.input)">

    @isset($label)
        <label for="{{ $for }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    @endisset

    <div @class(['relative', 'mt-1' => isset($label)])>
        <input
            {{ $attributes->wire('model') }}
            {{ $attributes->only('placeholder') }}
            @disabled($isDisabled)
            x-ref="input"
            id="{{ $for }}"
            @click="show = true"
            @input="show = true"
            @keydown.down="show = true; $focus.within($refs.results).first()"
            @keydown.enter.prevent.stop="$wire.addFirstItem().then(close($refs.input))"
            type="text"
            autocomplete="off"
            @class([
                'w-full rounded-md border border-gray-300 bg-white py-2 pl-3 pr-12 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary sm:text-sm',
                'border-red-400' => $errors->has($for),
                'border-gray-300' => !$errors->has($for),
            ])>

        <span @click="toggle()" class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-none">
            <svg class="h-5 w-5 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M10 3a.75.75 0 01.55.24l3.25 3.5a.75.75 0 11-1.1 1.02L10 4.852 7.3 7.76a.75.75 0 01-1.1-1.02l3.25-3.5A.75.75 0 0110 3zm-3.76 9.2a.75.75 0 011.06.04l2.7 2.908 2.7-2.908a.75.75 0 111.1 1.02l-3.25 3.5a.75.75 0 01-1.1 0l-3.25-3.5a.75.75 0 01.04-1.06z" clip-rule="evenodd" />
            </svg>
        </span>

        <ul
            x-ref="results"
            x-show="show"
            x-cloak
            x-transition.origin.top.left
            @click.outside="close()"
            @keydown.down.prevent="$focus.wrap().next()"
            @keydown.up.prevent="$focus.wrap().previous()"
            tabindex="-1" class="absolute z-50 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm" id="options" role="listbox">
            {{ $slot }}
        </ul>

        @error($for)
            <x-combobox-error-component message="{{ $message }}" />
        @enderror
    </div>
</div>
