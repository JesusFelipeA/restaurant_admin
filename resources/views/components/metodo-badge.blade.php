@props(['metodo'])

@php
    $config = [
        'EFECTIVO' => ['label' => 'Efectivo', 'class' => 'bg-[#2F7D4F]/10 text-[#2F7D4F]'],
        'TARJETA' => ['label' => 'Tarjeta', 'class' => 'bg-[#3B6B8C]/10 text-[#3B6B8C]'],
        'TRANSFERENCIA' => ['label' => 'Transferencia', 'class' => 'bg-[#C97A1A]/10 text-[#C97A1A]'],
    ][$metodo] ?? ['label' => $metodo, 'class' => 'bg-black/5 text-muted'];
@endphp

<span class="inline-flex text-xs font-semibold px-2.5 py-1 rounded-full {{ $config['class'] }}">
    {{ $config['label'] }}
</span>
