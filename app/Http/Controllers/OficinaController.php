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
        $oficinas = Oficina::withCount('users')->get();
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
            'nombre' => 'required|string|max:255',
            'siglas' => 'required|string|max:30|unique:oficinas,siglas',
            'estado' => 'required|string|max:50',
        ]);

        try {
            Oficina::create($data);
            return redirect()->route('oficinas')->with('correcto', 'Oficina registrada correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al guardar oficina: ' . $e->getMessage());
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
            'nombre' => 'required|string|max:255',
            'siglas' => 'required|string|max:30|unique:oficinas,siglas,' . $oficina->id,
            'estado' => 'required|string|max:50',
        ]);

        try {
            $oficina->update($data);
            return redirect()->route('oficinas')->with('success', 'Oficina actualizada correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al actualizar oficina: ' . $e->getMessage());
            return back()->withInput()->with('error', 'No se pudo actualizar la oficina.');
        }
    }

    public function destroy(Oficina $oficina)
    {
        try {
            if ($oficina->users()->exists()) {
                return redirect()->route('oficinas')
                    ->with('error', 'No se puede eliminar la oficina porque tiene usuarios asignados.');
            }

            $oficina->delete();
            return redirect()->route('oficinas')->with('success', 'Oficina eliminada correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al eliminar oficina: ' . $e->getMessage());
            return redirect()->route('oficinas')->with('error', 'Ocurrió un error al intentar eliminar la oficina.');
        }
    }
}
