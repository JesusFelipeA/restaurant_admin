@props(['metodo'])

@php
    $config = [
        'EFECTIVO' => ['label' => 'Efectivo', 'class' => 'bg-success/10 text-success ring-success/20'],
        'TARJETA' => ['label' => 'Tarjeta', 'class' => 'bg-info/10 text-info ring-info/20'],
        'TRANSFERENCIA' => ['label' => 'Transferencia', 'class' => 'bg-warning/10 text-warning ring-warning/20'],
    ][$metodo] ?? ['label' => $metodo, 'class' => 'bg-black/5 text-muted ring-black/10'];
@endphp

<span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full ring-1 ring-inset whitespace-nowrap {{ $config['class'] }}">
    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
    {{ $config['label'] }}
</span>
