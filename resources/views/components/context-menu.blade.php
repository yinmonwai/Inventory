<div class="contents" x-data="{ open: false, pos: null }" @close.stop="open = false"
    @contextmenu.prevent="open = ! open; pos = $event">
    {{ $trigger }}

    <template x-teleport="body">
        <div x-show="open" @contextmenu.prevent="open = false" @click="open = false" class="absolute inset-0">
            <div x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95" class="absolute z-50 mt-2 rounded-md shadow-lg"
                :style="{ top: pos?.y + 'px', left: pos?.x + 'px' }" {{-- @click="open = false" --}}>
                {{ $content }}
            </div>
        </div>
    </template>
</div>
