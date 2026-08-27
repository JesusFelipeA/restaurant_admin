@props(['label', 'value', 'accent' => 'text-primary'])

<div class="bg-white rounded-2xl border border-[#E4D8CB] p-5">
    <p class="text-sm text-[#6B5D53]">{{ $label }}</p>
    <p class="text-3xl font-bold {{ $accent }} mt-1">{{ $value }}</p>
</div>
