@props(['title', 'backRoute', 'subtitle' => null])

<div class="max-w-2xl mx-auto lg:mx-0">
    <div class="mb-5 flex items-center gap-3">
        <a href="{{ $backRoute }}" class="w-11 h-11 rounded-xl bg-white border border-line shadow-soft flex items-center justify-center text-muted hover:text-primary hover:border-primary transition shrink-0" aria-label="Regresar">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <div class="min-w-0">
            <h2 class="text-lg sm:text-xl font-extrabold truncate">{{ $title }}</h2>
            <p class="text-sm text-muted">{{ $subtitle ?? 'Completa la información y guarda los cambios.' }}</p>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="h-1.5 bg-gradient-to-r from-accent via-primary to-primaryDark"></div>
        <div class="p-5 sm:p-7">
            {{ $slot }}
        </div>
    </div>
</div>
