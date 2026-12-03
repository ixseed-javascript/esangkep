@props([
    'name',
    'title' => '',
    'maxWidth' => 'max-w-lg',
])

<div
    x-data="{ open: false }"
    x-on:open-modal.window="if ($event.detail === '{{ $name }}') open = true"
    x-on:close-modal.window="if ($event.detail === '{{ $name }}') open = false"
    x-on:keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/40 backdrop-blur-xs"
>
    <div
        x-show="open"
        x-transition.opacity
        @click.outside="open = false"
        class="w-full {{ $maxWidth }} bg-white rounded-2xl border border-line shadow-xl overflow-hidden"
    >
        <div class="px-6 py-4 border-b border-line flex items-center justify-between">
            <h3 class="text-base font-semibold text-ink">{{ $title }}</h3>
            <button type="button" @click="open = false" class="text-muted hover:text-ink p-1 rounded-lg">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="p-6">
            {{ $slot }}
        </div>
    </div>
</div>
