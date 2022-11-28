<button type="button"
        {{ $isDisabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => 'inline-flex items-center rounded-md border border-transparent px-4 py-2 text-sm font-medium shadow-sm focus:outline-none']) }}
        {{ $attributes->wire('click') }}
        {{ $attributes->whereStartsWith('x-') }}>
    {{ $label }}
</button>
