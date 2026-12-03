<div {{ $attributes->merge(['class' => 'overflow-x-auto']) }}>
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b border-line bg-ivory/60 text-xs font-semibold text-muted uppercase tracking-wider">
                {{ $head }}
            </tr>
        </thead>
        <tbody class="divide-y divide-line text-sm text-ink">
            {{ $slot }}
        </tbody>
    </table>
</div>
