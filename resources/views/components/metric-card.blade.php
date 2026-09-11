@props(['label', 'value', 'accent' => 'primary', 'icon' => 'coin'])

@php
    $accents = [
        'primary' => ['bg' => 'bg-primary/10', 'text' => 'text-primary'],
        'green' => ['bg' => 'bg-[#2F7D4F]/10', 'text' => 'text-[#2F7D4F]'],
        'blue' => ['bg' => 'bg-[#3B6B8C]/10', 'text' => 'text-[#3B6B8C]'],
        'amber' => ['bg' => 'bg-[#C97A1A]/10', 'text' => 'text-[#C97A1A]'],
        'ink' => ['bg' => 'bg-ink/5', 'text' => 'text-ink'],
    ][$accent] ?? ['bg' => 'bg-primary/10', 'text' => 'text-primary'];

    $icons = [
        'coin' => 'M12 8c-1.66 0-3 .9-3 2s1.34 2 3 2 3 .9 3 2-1.34 2-3 2m0-8v1m0 7v1m9-4a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        'cash' => 'M3 8h18v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8Zm0 0 2-4h14l2 4M12 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z',
        'card' => 'M3 6h18a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Zm-1 5h20',
        'bank' => 'M3 21h18M4 10h16M4 10l8-6 8 6M6 10v9m4-9v9m4-9v9m4-9v9',
        'ticket' => 'M4 9a2 2 0 0 0 0-4H3v4h1Zm0 6a2 2 0 0 1 0 4H3v-4h1ZM3 9h18M3 15h18',
    ][$icon] ?? $icons['coin'] ?? '';
@endphp

<div class="bg-white rounded-2xl border border-[#E4D8CB]/70 shadow-soft p-5 hover:shadow-card transition">
    <div class="flex items-center justify-between mb-3">
        <p class="text-sm font-medium text-muted">{{ $label }}</p>
        <div class="w-9 h-9 rounded-xl {{ $accents['bg'] }} {{ $accents['text'] }} flex items-center justify-center">
            <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="{{ $icons }}" />
            </svg>
        </div>
    </div>
    <p class="text-2xl font-extrabold {{ $accents['text'] }}">{{ $value }}</p>
</div>
