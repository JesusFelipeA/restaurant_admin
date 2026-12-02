@props(['label', 'value', 'accent' => 'primary', 'icon' => 'coin'])

@php
    $accents = [
        'primary' => ['bg' => 'bg-primary/10', 'text' => 'text-primary', 'bar' => 'bg-primary'],
        'green' => ['bg' => 'bg-success/10', 'text' => 'text-success', 'bar' => 'bg-success'],
        'blue' => ['bg' => 'bg-info/10', 'text' => 'text-info', 'bar' => 'bg-info'],
        'amber' => ['bg' => 'bg-warning/10', 'text' => 'text-warning', 'bar' => 'bg-warning'],
        'ink' => ['bg' => 'bg-ink/5', 'text' => 'text-ink', 'bar' => 'bg-ink'],
    ][$accent] ?? ['bg' => 'bg-primary/10', 'text' => 'text-primary', 'bar' => 'bg-primary'];

    $iconPaths = [
        'coin' => 'M12 8c-1.66 0-3 .9-3 2s1.34 2 3 2 3 .9 3 2-1.34 2-3 2m0-8v1m0 7v1m9-4a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        'cash' => 'M3 8h18v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8Zm0 0 2-4h14l2 4M12 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z',
        'card' => 'M3 6h18a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Zm-1 5h20',
        'bank' => 'M3 21h18M4 10h16M4 10l8-6 8 6M6 10v9m4-9v9m4-9v9m4-9v9',
        'ticket' => 'M4 9a2 2 0 0 0 0-4H3v4h1Zm0 6a2 2 0 0 1 0 4H3v-4h1ZM3 9h18M3 15h18',
    ];
    $path = $iconPaths[$icon] ?? $iconPaths['coin'];
@endphp

<div class="card relative overflow-hidden p-4 sm:p-5 hover:shadow-card transition">
    <span class="absolute left-0 top-4 bottom-4 w-1 rounded-r-full {{ $accents['bar'] }}"></span>
    <div class="flex items-start justify-between gap-3">
        <p class="text-xs sm:text-sm font-semibold text-muted leading-snug">{{ $label }}</p>
        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl {{ $accents['bg'] }} {{ $accents['text'] }} flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="{{ $path }}" />
            </svg>
        </div>
    </div>
    <p class="mt-2 text-xl sm:text-2xl font-extrabold tabular truncate {{ $accents['text'] }}">{{ $value }}</p>
</div>
