@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<div class="min-h-screen bg-[#F7F3EE] flex overflow-hidden">

    {{-- =========================================================
        PANEL IZQUIERDO
    ========================================================== --}}
    <div class="hidden lg:flex lg:w-[55%] relative overflow-hidden
                bg-gradient-to-br from-[#3A160F] via-[#6B2819] to-[#8B3A24]">

        {{-- Decoración --}}
        <div class="absolute -top-40 -left-40 w-[500px] h-[500px]
                    rounded-full bg-[#D99A5B]/10 blur-3xl"></div>

        <div class="absolute -bottom-52 -right-40 w-[600px] h-[600px]
                    rounded-full bg-black/20 blur-3xl"></div>

        <div class="absolute top-1/2 left-1/2 w-[450px] h-[450px]
                    -translate-x-1/2 -translate-y-1/2
                    rounded-full border border-white/5"></div>

        <div class="absolute top-1/2 left-1/2 w-[320px] h-[320px]
                    -translate-x-1/2 -translate-y-1/2
                    rounded-full border border-white/5"></div>

        {{-- Patrón decorativo --}}
        <div class="absolute inset-0 opacity-[0.035]"
             style="background-image: radial-gradient(#fff 1px, transparent 1px);
                    background-size: 22px 22px;">
        </div>

        {{-- Contenido --}}
        <div class="relative z-10 flex flex-col justify-between w-full p-14">

            {{-- Logo --}}
            <div>
                <div class="flex items-center gap-4">

                    <div class="w-14 h-14 rounded-2xl
                                bg-white/10 backdrop-blur-md
                                border border-white/15
                                flex items-center justify-center
                                text-3xl shadow-2xl">
                        🍖
                    </div>

                    <div>
                        <p class="text-white text-xl font-extrabold tracking-tight">
                            Barbacoa
                        </p>

                        <p class="text-white/50 text-xs uppercase tracking-[0.2em]">
                            Sistema administrativo
                        </p>
                    </div>

                </div>
            </div>

            {{-- Centro --}}
            <div class="max-w-xl">

                <div class="inline-flex items-center gap-2
                            px-3 py-1.5 rounded-full
                            bg-white/10 border border-white/10
                            text-white/70 text-xs font-medium mb-6">

                    <span class="w-1.5 h-1.5 rounded-full bg-[#E9A15A]"></span>
                    Panel de administración
                </div>

                <h2 class="text-5xl font-black text-white
                           tracking-tight leading-[1.05]">
                    Todo el restaurante.
                    <span class="text-[#E9A15A]">
                        Bajo control.
                    </span>
                </h2>

                <p class="mt-6 text-white/65 text-base leading-7 max-w-lg">
                    Administra mesas, productos, ventas, inventario y cortes
                    de caja desde una sola plataforma, sincronizada con la
                    aplicación de tus meseros.
                </p>

                {{-- Estadísticas --}}
                <div class="grid grid-cols-3 gap-3 mt-10 max-w-lg">

                    <div class="rounded-2xl bg-white/[0.07]
                                border border-white/10
                                backdrop-blur-sm p-5">

                        <p class="text-3xl font-black text-white">
                            22
                        </p>

                        <p class="text-white/45 text-xs mt-1">
                            Productos
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white/[0.07]
                                border border-white/10
                                backdrop-blur-sm p-5">

                        <p class="text-3xl font-black text-white">
                            10
                        </p>

                        <p class="text-white/45 text-xs mt-1">
                            Mesas
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white/[0.07]
                                border border-white/10
                                backdrop-blur-sm p-5">

                        <p class="text-3xl font-black text-white">
                            3
                        </p>

                        <p class="text-white/45 text-xs mt-1">
                            Pagos
                        </p>
                    </div>

                </div>

            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-between text-xs text-white/35">
                <span>
                    Sistema de gestión
                </span>

                <span>
                    v1.0
                </span>
            </div>

        </div>
    </div>


    {{-- =========================================================
        PANEL DERECHO
    ========================================================== --}}
    <div class="flex-1 flex items-center justify-center
                px-5 py-10 sm:px-8">

        <div class="w-full max-w-md">

            {{-- Logo móvil --}}
            <div class="lg:hidden text-center mb-10">

                <div class="inline-flex items-center justify-center
                            w-16 h-16 rounded-2xl
                            bg-[#6B2819] shadow-xl
                            text-3xl mb-4">
                    🍖
                </div>

                <h2 class="text-2xl font-black text-[#3A160F]">
                    Barbacoa
                </h2>

                <p class="text-[#8A7C70] text-sm mt-1">
                    Sistema administrativo
                </p>

            </div>


            {{-- Encabezado --}}
            <div class="mb-7">

                <p class="text-[#A15B3C] text-xs font-bold
                          uppercase tracking-[0.18em] mb-2">
                    Acceso administrativo
                </p>

                <h1 class="text-3xl font-black text-[#2D211B]
                           tracking-tight">
                    Bienvenido de vuelta
                </h1>

                <p class="text-[#8A7C70] text-sm mt-2">
                    Ingresa tus credenciales para continuar.
                </p>

            </div>


            {{-- Errores --}}
            @if ($errors->any())
                <div class="mb-5 rounded-2xl
                            bg-[#B23A2E]/10
                            border border-[#B23A2E]/15
                            px-4 py-3.5">

                    <div class="flex gap-3">

                        <div class="flex-shrink-0 w-8 h-8 rounded-lg
                                    bg-[#B23A2E]/10
                                    flex items-center justify-center">
                            ⚠️
                        </div>

                        <div class="text-sm text-[#B23A2E]">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>

                    </div>
                </div>
            @endif


            {{-- FORMULARIO --}}
            <form method="POST"
                  action="{{ route('login') }}"
                  class="bg-white rounded-3xl
                         border border-[#E8DED4]
                         shadow-[0_20px_60px_rgba(67,38,22,0.08)]
                         p-7 sm:p-8">

                @csrf

                {{-- Usuario --}}
                <div class="mb-5">

                    <label for="usuario"
                           class="block text-sm font-bold text-[#3A2B23] mb-2">
                        Usuario
                    </label>

                    <div class="relative">

                        <div class="absolute left-4 top-1/2
                                    -translate-y-1/2
                                    text-[#9B8B7D]">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a8.25 8.25 0 0 1 15 0"/>
                            </svg>
                        </div>

                        <input
                            id="usuario"
                            name="usuario"
                            type="text"
                            value="{{ old('usuario') }}"
                            autofocus
                            autocomplete="username"
                            placeholder="Ingresa tu usuario"
                            class="w-full rounded-2xl
                                   border border-[#E3D8CE]
                                   bg-[#FCFAF8]
                                   pl-12 pr-4 py-3.5
                                   text-sm text-[#30231C]
                                   placeholder:text-[#B6A99E]
                                   outline-none
                                   transition-all duration-200
                                   focus:bg-white
                                   focus:border-[#8B3A24]
                                   focus:ring-4
                                   focus:ring-[#8B3A24]/10">
                    </div>

                </div>


                {{-- Contraseña --}}
                <div class="mb-6">

                    <div class="flex items-center justify-between mb-2">

                        <label for="password"
                               class="block text-sm font-bold text-[#3A2B23]">
                            Contraseña
                        </label>

                    </div>

                    <div class="relative">

                        <div class="absolute left-4 top-1/2
                                    -translate-y-1/2
                                    text-[#9B8B7D]">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M16.5 10.5V7.125a4.125 4.125 0 0 0-8.25 0V10.5m-.75 0h9.75A1.5 1.5 0 0 1 18.75 12v6.375a1.5 1.5 0 0 1-1.5 1.5h-10.5a1.5 1.5 0 0 1-1.5-1.5V12a1.5 1.5 0 0 1 1.5-1.5Z"/>
                            </svg>

                        </div>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            placeholder="Ingresa tu contraseña"
                            class="w-full rounded-2xl
                                   border border-[#E3D8CE]
                                   bg-[#FCFAF8]
                                   pl-12 pr-4 py-3.5
                                   text-sm text-[#30231C]
                                   placeholder:text-[#B6A99E]
                                   outline-none
                                   transition-all duration-200
                                   focus:bg-white
                                   focus:border-[#8B3A24]
                                   focus:ring-4
                                   focus:ring-[#8B3A24]/10">
                    </div>

                </div>


                {{-- Botón --}}
                <button
                    type="submit"
                    class="group w-full
                           flex items-center justify-center gap-2
                           rounded-2xl
                           bg-gradient-to-r from-[#6B2819] to-[#8B3A24]
                           text-white
                           font-bold
                           py-3.5
                           shadow-[0_10px_25px_rgba(107,40,25,0.25)]
                           transition-all duration-200
                           hover:-translate-y-0.5
                           hover:shadow-[0_14px_30px_rgba(107,40,25,0.30)]
                           active:translate-y-0
                           focus:outline-none
                           focus:ring-4
                           focus:ring-[#8B3A24]/20">

                    <span>
                        Iniciar sesión
                    </span>

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5 transition-transform
                                group-hover:translate-x-1"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M13.5 4.5 19.5 12m0 0-6 7.5M19.5 12H4.5"/>
                    </svg>

                </button>

            </form>


            {{-- Seguridad --}}
            <div class="flex items-center justify-center gap-2
                        mt-6 text-xs text-[#9B8B7D]">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-4 h-4"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 3.75 5.25 6v5.25c0 4.36 2.79 7.92 6.75 9 3.96-1.08 6.75-4.64 6.75-9V6L12 3.75Z"/>
                </svg>

                <span>
                    Acceso exclusivo para administradores
                </span>

            </div>

            <p class="text-center text-[11px]
                      text-[#B0A399] mt-4">
                Sistema de mesas y ventas · © {{ date('Y') }}
            </p>

        </div>

    </div>

</div>
@endsection