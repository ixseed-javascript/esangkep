@props([
    'value' => 0,
    'showLabel' => true,
])

@php
    $pct = max(0, min(100, (int) $value));
    $barColor = $pct >= 100 ? 'bg-primary' : ($pct >= 50 ? 'bg-primary/85' : 'bg-gold');
@endphp

<div class="flex items-center gap-3">
    <div class="flex-1 h-2 bg-sage rounded-full overflow-hidden">
        <div class="h-full {{ $barColor }} rounded-full transition-all duration-300" style="width: {{ $pct }}%"></div>
    </div>
    @if($showLabel)
        <span class="text-xs font-semibold text-ink tabular-nums w-9 text-right">{{ $pct }}%</span>
    @endif
</div>
