@props(['label', 'tone' => 'muted'])

@php
    $tones = [
        'green' => 'bg-success/10 text-success ring-success/20',
        'blue' => 'bg-info/10 text-info ring-info/20',
        'red' => 'bg-danger/10 text-danger ring-danger/20',
        'amber' => 'bg-warning/10 text-warning ring-warning/20',
        'muted' => 'bg-black/5 text-muted ring-black/10',
    ][$tone] ?? 'bg-black/5 text-muted ring-black/10';
@endphp

<span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full ring-1 ring-inset whitespace-nowrap {{ $tones }}">
    {{ $label }}
</span>
