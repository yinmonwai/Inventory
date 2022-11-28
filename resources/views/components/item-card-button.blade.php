<button type="button" {{ $attributes->wire('click') }}
        @class([
            'border rounded-md h-[5rem] w-[5.7rem] flex-1 flex-shrink-0 flex items-center justify-center text-xs',
            'bg-primary text-white hover:bg-blue-900' => $active,
            // 'bg-gray-200' => !$active,
            'bg-reserved-confirmed' => !$active,
        ])>
    <div class="h-full w-full flex items-center justify-center px-2 py-1">
        {!! $label !!}
    </div>
</button>
