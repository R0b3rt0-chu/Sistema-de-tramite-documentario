@extends('layouts.main')

@section('subtitulo', 'Editar Oficina')

@section('contenido')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800">Editar Oficina / Área Interna</h2>
                <p class="text-sm text-slate-500">Actualiza los datos de {{ $oficina->nombre }}.</p>
            </div>
            <a href="{{ route('oficinas') }}"
                class="text-sm font-medium text-slate-600 hover:text-slate-800 px-3 py-2 rounded-xl border border-slate-200">
                <i class="fas fa-arrow-left mr-1"></i> Volver al listado
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
            <form method="POST" action="{{ route('oficinas.update', $oficina) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="siglas" class="block text-sm font-medium text-slate-700 mb-1">Siglas</label>
                        <input type="text" id="siglas" name="siglas" value="{{ old('siglas', $oficina->siglas) }}" required
                            placeholder="Ej: MP, DIR, SEC-ACAD"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @error('siglas')
                            <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="estado" class="block text-sm font-medium text-slate-700 mb-1">Estado</label>
                        <select id="estado" name="estado" required
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="Activo" {{ old('estado', $oficina->estado) == 'Activo' ? 'selected' : '' }}>Activo</option>
                            <option value="Inactivo" {{ old('estado', $oficina->estado) == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                        @error('estado')
                            <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nombre" class="block text-sm font-medium text-slate-700 mb-1">Nombre de Oficina</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $oficina->nombre) }}" required
                            placeholder="Ej: Mesa de Partes, Dirección, Secretaría Académica"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @error('nombre')
                            <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="user_id" class="block text-sm font-medium text-slate-700 mb-1">Responsable (Usuario)</label>
                        @php
                            $responsableId = old('user_id', optional($responsableActual)->id);
                        @endphp
                        <select id="user_id" name="user_id"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="">-- Sin responsable asignado --</option>
                            @foreach ($usuarios as $usuario)
                                <option value="{{ $usuario->id }}" {{ $responsableId == $usuario->id ? 'selected' : '' }}>
                                    {{ $usuario->name }} ({{ $usuario->rol }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-2 flex justify-end space-x-3">
                    <a href="{{ route('oficinas') }}"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Cancelar
                    </a>
                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-5 rounded-xl shadow-sm transition inline-flex items-center space-x-2 cursor-pointer">
                        <i class="fas fa-save"></i>
                        <span>Actualizar oficina</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection