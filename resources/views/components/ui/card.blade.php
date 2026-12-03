@props([
    'title' => null,
    'subtitle' => null,
    'padding' => true,
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-line shadow-[0_1px_3px_rgba(23,76,60,0.04)]']) }}>
    @if($title || isset($headerActions))
        <div class="px-6 py-4 border-b border-line flex items-center justify-between gap-4">
            <div>
                @if($title)
                    <h2 class="text-base font-semibold text-ink">{{ $title }}</h2>
                @endif
                @if($subtitle)
                    <p class="text-xs text-muted mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($headerActions)
                <div class="flex items-center gap-2">
                    {{ $headerActions }}
                </div>
            @endisset
        </div>
    @endif

    <div class="{{ $padding ? 'p-6' : '' }}">
        {{ $slot }}
    </div>
</div>
