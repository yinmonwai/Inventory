<button type="button" {{ $attributes->wire('click') }}
        @class([
            'col-span-1 border rounded-md h-[5rem]  flex flex-col text-xs',
            'bg-primary text-white hover:bg-blue-900' => $active,
            'bg-departure' => !$active,
        ])>
    <div class=" flex-1 py-1 px-2 flex items-center justify-center w-full">
        <span class="font-semibold">
            {!! $label !!}
        </span>
    </div>
    <div class="px-2 py-1 w-full text-center">
        <span>
            MMK&nbsp;{{ $price }}
        </span>
    </div>
</button>
