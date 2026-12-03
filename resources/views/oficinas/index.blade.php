@extends('layouts.main')

@section('subtitulo', 'Oficinas')

@section('contenido')
@if (session('correcto'))
    <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 text-sm">
        {{ session('correcto') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 px-4 py-3 rounded-xl bg-red-50 text-red-700 border border-red-200 text-sm">
        {{ session('error') }}
    </div>
@endif
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-800">Oficinas y Áreas Internas</h2>
                <p class="text-sm text-slate-500">Dependencias del CETPRO Chachapoyas habilitadas para derivación.</p>
            </div>
            <a href="{{ route('oficinas.create') }}"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-sm font-medium transition shadow-sm">
                <i class="fas fa-plus mr-1"></i> Nueva Oficina
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-600 text-sm bg-slate-50">
                        <th class="py-3 px-4 font-semibold">Siglas</th>
                        <th class="py-3 px-4 font-semibold">Nombre de Oficina</th>
                        <th class="py-3 px-4 font-semibold">Responsable</th>
                        <th class="py-3 px-4 font-semibold text-center">Estado</th>
                        <th class="py-3 px-4 font-semibold text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse ($oficinas as $oficina)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-4 font-semibold text-slate-800">{{ $oficina->siglas }}</td>
                            <td class="py-3 px-4">{{ $oficina->nombre }}</td>
                            <td class="py-3 px-4">
                                @if ($oficina->users->count() > 0)
                                    @foreach ($oficina->users as $usuario)
                                        {{ $usuario->name }}@if (!$loop->last), @endif
                                    @endforeach
                                @else
                                    <span class="text-slate-400 italic">Sin asignar</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-medium {{ $oficina->estado === 'Activo' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                    {{ $oficina->estado }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2">
                                <a href="{{ route('oficinas.edit', $oficina) }}"
                                    class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-medium bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 transition">
                                    <i class="fas fa-edit mr-1"></i>
                                </a>

                                <form action="{{ route('oficinas.destroy', $oficina) }}" method="POST" class="inline"
                                    onsubmit="return confirm('¿Estás seguro de eliminar la oficina {{ $oficina->nombre }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-medium bg-red-50 text-red-700 hover:bg-red-100 border border-red-200 transition cursor-pointer">
                                        <i class="fas fa-trash-alt mr-1"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">
                                    Aún no hay oficinas registradas (Ej: Mesa de Partes, Dirección, Secretaría Académica).
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endsection
