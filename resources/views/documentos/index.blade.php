@extends('layouts.main')

@section('subtitulo', 'Documentos')

@section('contenido')
    {{-- 1. Mensaje de éxito si se derivó o finalizó un documento --}}
    @if (session('correcto'))
        <div
            class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm mb-6 flex items-center space-x-2">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('correcto') }}</span>
        </div>
    @endif

    {{-- 2. Mensaje de error si ocurre algún problema --}}
    @if (session('error'))
        <div
            class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-6 flex items-center space-x-2">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-800">Bandeja de Documentos y Derivaciones</h2>
                <p class="text-sm text-slate-500">Control de documentos recibidos, derivados y archivados por oficina.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-600 text-sm bg-slate-50">
                        <th class="py-3 px-4 font-semibold">Expediente</th>
                        <th class="py-3 px-4 font-semibold">Origen</th>
                        <th class="py-3 px-4 font-semibold">Destino</th>
                        <th class="py-3 px-4 font-semibold">Proveído / Observación</th>
                        <th class="py-3 px-4 font-semibold text-center">Archivo</th>
                        <th class="py-3 px-4 font-semibold text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse ($movimientos as $mov)
                        <tr class="hover:bg-slate-50">
                            {{-- Código de expediente y asunto --}}
                            <td class="py-3 px-4">
                                <span class="font-semibold text-slate-800">{{ $mov->tramite->codigo_expediente ?? '-' }}</span>
                                <div class="text-xs text-slate-500">{{ $mov->tramite->asunto ?? '' }}</div>
                            </td>

                            {{-- Oficina de origen y destino --}}
                            <td class="py-3 px-4">{{ $mov->oficinaOrigen->nombre ?? 'Mesa de Partes' }}</td>
                            <td class="py-3 px-4">{{ $mov->oficinaDestino->nombre ?? '-' }}</td>

                            {{-- Proveído y estado del movimiento con if / elseif / else --}}
                            <td class="py-3 px-4">
                                <div>{{ $mov->proveido }}</div>
                                @if ($mov->estado_movimiento == 'pendiente')
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                        Pendiente
                                    </span>
                                @elseif ($mov->estado_movimiento == 'archivado')
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Archivado / Finalizado
                                    </span>
                                @else
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                        {{ ucfirst($mov->estado_movimiento) }}
                                    </span>
                                @endif
                            </td>

                            {{-- Enlace al archivo de respuesta o archivo inicial del trámite --}}
                            <td class="py-3 px-4 text-center">
                                @if ($mov->archivo_respuesta)
                                    <a href="{{ asset('storage/' . $mov->archivo_respuesta) }}" target="_blank"
                                        class="text-indigo-600 hover:underline text-xs font-medium">
                                        <i class="fas fa-file-pdf mr-1"></i>Ver
                                    </a>
                                @elseif ($mov->tramite && $mov->tramite->archivo_adjunto)
                                    <a href="{{ asset('storage/' . $mov->tramite->archivo_adjunto) }}" target="_blank"
                                        class="text-slate-600 hover:underline text-xs font-medium">
                                        <i class="fas fa-paperclip mr-1"></i>Inicial
                                    </a>
                                @else
                                    <span class="text-slate-400 text-xs">Sin archivo</span>
                                @endif
                            </td>

                            {{-- Acciones: Derivar o Finalizar cuando el movimiento está pendiente --}}
                            <td class="py-3 px-4 text-right">
                                @if ($mov->estado_movimiento == 'pendiente')
                                    <div class="flex flex-col gap-2 items-end">
                                        {{-- Formulario para derivar a otra oficina --}}
                                        <form action="{{ route('documentos.derivar', $mov->id) }}" method="POST"
                                            enctype="multipart/form-data"
                                            class="inline-flex flex-col sm:flex-row gap-2 items-end sm:items-center justify-end">
                                            @csrf
                                            <select name="oficina_destino_id" required
                                                class="border border-slate-300 rounded-lg px-2 py-1 text-xs focus:outline-none focus:border-indigo-600">
                                                <option value="">Derivar a...</option>
                                                @foreach ($oficinas as $oficina)
                                                    <option value="{{ $oficina->id }}">{{ $oficina->nombre }}</option>
                                                @endforeach
                                            </select>

                                            <input type="text" name="proveido" placeholder="Proveído..." required
                                                class="border border-slate-300 rounded-lg px-2 py-1 text-xs w-36 focus:outline-none focus:border-indigo-600">

                                            <button type="submit"
                                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded-lg text-xs font-medium transition cursor-pointer">
                                                Derivar
                                            </button>
                                        </form>

                                        {{-- Formulario para finalizar / archivar el trámite --}}
                                        <form action="{{ route('documentos.finalizar', $mov->id) }}" method="POST"
                                            onsubmit="return confirm('¿Confirmas que este trámite ya fue atendido y finalizado?');">
                                            @csrf
                                            <button type="submit"
                                                class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1 rounded-lg text-xs font-medium transition cursor-pointer">
                                                <i class="fas fa-check mr-1"></i> Finalizar Trámite
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400 italic">Atendido</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                No hay movimientos documentarios en bandeja.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection