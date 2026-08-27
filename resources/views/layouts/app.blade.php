<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel') · Barbacoa Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#B5472B',
                        primaryDark: '#8C3A22',
                        primaryLight: '#E8C9B8',
                        secondary: '#2F5D50',
                        accent: '#E8A33D',
                        surfaceAlt: '#F3EBE2',
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-[#FBF7F2] text-[#2B221D] min-h-screen">

@auth
<div class="flex min-h-screen">
    <aside class="w-60 bg-primary text-white flex flex-col shrink-0">
        <div class="px-5 py-6">
            <p class="text-xl font-bold">🍖 Barbacoa</p>
            <p class="text-primaryLight text-sm">Panel administrativo</p>
        </div>
        <nav class="flex-1 px-2 space-y-1">
            @php
                $links = [
                    ['route' => 'dashboard', 'label' => 'Dashboard'],
                    ['route' => 'ventas.index', 'label' => 'Ventas'],
                    ['route' => 'mesas.index', 'label' => 'Mesas'],
                    ['route' => 'categorias.index', 'label' => 'Categorías'],
                    ['route' => 'productos.index', 'label' => 'Productos'],
                    ['route' => 'usuarios.index', 'label' => 'Usuarios'],
                ];
            @endphp
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                   class="block px-4 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs($link['route'] . '*') ? 'bg-white/20' : 'hover:bg-white/10' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>
        <div class="px-4 py-4 border-t border-white/20">
            <p class="text-sm">{{ auth()->user()->nombre }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs text-primaryLight hover:text-white mt-1">Cerrar sesión</button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-8">
        @if (session('status'))
            <div class="mb-4 rounded-lg bg-green-100 text-green-800 px-4 py-3 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 text-red-800 px-4 py-3 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
@else
    @yield('content')
@endauth

</body>
</html>
