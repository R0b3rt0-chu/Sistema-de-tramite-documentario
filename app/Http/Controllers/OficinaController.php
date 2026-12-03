<?php

namespace App\Http\Controllers;

use App\Models\Oficina;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OficinaController extends Controller
{
    public function index()
    {
        $oficinas = Oficina::with('users')->get();
        return view('oficinas.index', compact('oficinas'));
    }

    public function create()
    {
        $usuarios = User::orderBy('name')->get();
        return view('oficinas.create', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siglas'  => 'required|string|max:20|unique:oficinas,siglas',
            'nombre'  => 'required|string|max:100',
            'estado'  => 'required|in:Activo,Inactivo',
            'user_id' => 'nullable|exists:users,id',
        ]);

        try {
            $oficina = Oficina::create($data);

            if ($request->user_id) {
                $usuario = User::find($request->user_id);
                $usuario->oficina_id = $oficina->id;
                $usuario->save();
            }

            return redirect()->route('oficinas')->with('correcto', 'Oficina registrada correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al crear oficina: ' . $e->getMessage());
            return redirect()->route('oficinas')->with('error', 'No se pudo registrar la oficina.');
        }
    }

    public function edit(Oficina $oficina)
    {
        $usuarios = User::orderBy('name')->get();
        $responsableActual = $oficina->users()->first();

        return view('oficinas.edit', compact('oficina', 'usuarios', 'responsableActual'));
    }

    public function update(Request $request, Oficina $oficina)
    {
        $data = $request->validate([
            'siglas'  => 'required|string|max:20|unique:oficinas,siglas,' . $oficina->id,
            'nombre'  => 'required|string|max:100',
            'estado'  => 'required|in:Activo,Inactivo',
            'user_id' => 'nullable|exists:users,id',
        ]);

        try {
            $oficina->update($data);

            foreach ($oficina->users as $anterior) {
                $anterior->oficina_id = null;
                $anterior->save();
            }

            if ($request->user_id) {
                $usuario = User::find($request->user_id);
                $usuario->oficina_id = $oficina->id;
                $usuario->save();
            }

            return redirect()->route('oficinas')->with('correcto', 'Oficina actualizada correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al actualizar oficina: ' . $e->getMessage());
            return redirect()->route('oficinas')->with('error', 'No se pudo actualizar la oficina.');
        }
    }

    public function destroy(Oficina $oficina)
    {
        try {
            if ($oficina->users->count() > 0) {
                return redirect()->route('oficinas')->with('error', 'No se puede eliminar la oficina porque tiene usuarios asignados.');
            }

            $oficina->delete();

            return redirect()->route('oficinas')->with('correcto', 'Oficina eliminada correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al eliminar oficina: ' . $e->getMessage());
            return redirect()->route('oficinas')->with('error', 'No se pudo eliminar la oficina.');
        }
    }
}
