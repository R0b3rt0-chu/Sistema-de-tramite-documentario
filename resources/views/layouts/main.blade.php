<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SITDOC - CETPRO Chachapoyas | @yield('subtitulo', 'Sistema')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-slate-100 text-slate-800 antialiased" x-data="{ open: false }">

    <div class="min-h-screen flex flex-col md:flex-row">

        {{-- 1. MENÚ PARA LAPTOP --}}
        <aside class="hidden md:flex md:w-64 md:flex-col md:shrink-0 bg-slate-900 text-white justify-between">
            <div class="p-5">
                <div class="flex items-center space-x-3 mb-6 pb-4 border-b border-slate-800">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="w-10 h-10 object-contain rounded-full bg-white p-1">
                    <div>
                        <div class="font-bold text-base leading-tight">SITDOC</div>
                        <div class="text-xs text-slate-400">Trámite Documentario</div>
                    </div>
                </div>

                @include('layouts.partials.menu')
            </div>

            @auth
                @php
                    $partesNombre = preg_split('/\s+/', trim(Auth::user()->name));
                    if (count($partesNombre) >= 2) {
                        $iniciales = strtoupper(substr($partesNombre[0], 0, 1) . substr($partesNombre[1], 0, 1));
                    } else {
                        $iniciales = strtoupper(substr($partesNombre[0], 0, 2));
                    }

                    if (!empty(Auth::user()->rol)) {
                        $rolUsuario = ucfirst(Auth::user()->rol);
                    } elseif (!empty(Auth::user()->cargo)) {
                        $rolUsuario = ucfirst(Auth::user()->cargo);
                    } else {
                        $rolUsuario = 'Usuario';
                    }
                @endphp
                <div class="p-4 border-t border-slate-800 space-y-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center font-semibold text-xs shrink-0">
                            {{ $iniciales }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-medium truncate">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-slate-400 truncate">{{ $rolUsuario }}</div>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center space-x-2 text-red-400 hover:bg-slate-800 px-3 py-2 rounded-lg text-sm transition cursor-pointer">
                            <i class="fas fa-sign-out-alt w-4 text-center"></i>
                            <span>Cerrar sesión</span>
                        </button>
                    </form>
                </div>
            @endauth
        </aside>

        {{-- =========================================================
             2. CONTENEDOR DERECHO (Barra superior + Contenido)
             ========================================================= --}}
        <div class="flex-1 min-w-0 flex flex-col">

            {{-- Barra superior --}}
            <header class="bg-white border-b border-slate-200 px-4 md:px-6 py-4 flex items-center justify-between">
                <h1 class="text-base md:text-xl font-bold text-slate-800 truncate">
                    SITDOC - CETPRO Chachapoyas <span class="text-slate-400 font-normal">| @yield('subtitulo')</span>
                </h1>

                {{-- Botón SOLO visible en celular (se oculta en laptop con md:hidden) --}}
                <button type="button"
                        @click="open = !open"
                        class="md:hidden inline-flex items-center space-x-2 px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 text-sm font-medium">
                    <i class="fas" :class="open ? 'fa-times' : 'fa-bars'"></i>
                    <span>Menú</span>
                </button>
            </header>

            {{-- Menú desplegable SOLO para celular con Alpine (md:hidden) --}}
            <div x-show="open"
                 x-transition
                 style="display: none;"
                 class="md:hidden bg-slate-900 text-white px-4 py-4 border-b border-slate-800 space-y-4">
                @include('layouts.partials.menu')

                @auth
                    <div class="pt-3 border-t border-slate-800 flex items-center justify-between">
                        <span class="text-xs text-slate-300">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs text-red-400 hover:underline">Cerrar sesión</button>
                        </form>
                    </div>
                @endauth
            </div>

            {{-- Contenido principal --}}
            <main class="flex-1 p-4 md:p-6 min-w-0">
                @yield('contenido')
            </main>
        </div>

    </div>

</body>
</html>