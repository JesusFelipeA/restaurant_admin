@props(['title', 'backRoute'])

<div class="mb-6 flex items-center gap-3">
    <a href="{{ $backRoute }}" class="w-9 h-9 rounded-xl bg-white border border-[#E4D8CB] flex items-center justify-center text-muted hover:text-primary hover:border-primary transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    </a>
    <h1 class="text-lg font-extrabold">{{ $title }}</h1>
</div>

<div class="bg-white rounded-2xl border border-[#E4D8CB]/70 shadow-soft p-6 max-w-lg">
    {{ $slot }}
</div>
