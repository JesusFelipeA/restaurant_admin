@props(['label', 'tone' => 'muted'])

@php
    $tones = [
        'green' => 'bg-[#2F7D4F]/10 text-[#2F7D4F]',
        'blue' => 'bg-[#3B6B8C]/10 text-[#3B6B8C]',
        'red' => 'bg-[#B23A2E]/10 text-[#B23A2E]',
        'amber' => 'bg-[#C97A1A]/10 text-[#C97A1A]',
        'muted' => 'bg-black/5 text-muted',
    ][$tone] ?? 'bg-black/5 text-muted';
@endphp

<span class="inline-flex text-xs font-semibold px-2.5 py-1 rounded-full {{ $tones }}">
    {{ $label }}
</span>
