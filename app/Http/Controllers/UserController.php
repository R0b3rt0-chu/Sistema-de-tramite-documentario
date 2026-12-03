<?php

namespace App\Http\Controllers;

use App\Models\Oficina;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index()
    {
        $usuarios = User::with('oficina')->get();
        return view('Usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $oficinas = Oficina::orderBy('nombre')->get();
        return view('Usuarios.create', compact('oficinas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'telefono' => 'nullable|string|max:20',
            'rol' => 'required|string|max:100',
            'oficina_id' => 'nullable|exists:oficinas,id',
        ]);

        try {
            User::create($data);
            return redirect()->route('usuarios')->with('correcto', 'Usuario registrado correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al guardar usuario: ' . $e->getMessage());
            return redirect()->route('usuarios')->with('error', 'No se pudo registrar el usuario.');
        }
    }

    public function edit(User $usuario)
    {
        $oficinas = Oficina::orderBy('nombre')->get();
        return view('Usuarios.edit', compact('usuario', 'oficinas'));
    }

    public function update(Request $request, User $usuario)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $usuario->id,
            'password' => 'nullable|string|min:8|confirmed',
            'telefono' => 'nullable|string|max:20',
            'rol' => 'required|string|max:100',
            'oficina_id' => 'nullable|exists:oficinas,id',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        try {
            $usuario->update($data);
            return redirect()->route('usuarios')->with('correcto', 'Usuario actualizado correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al actualizar usuario: ' . $e->getMessage());
            return redirect()->route('usuarios')->with('error', 'No se pudo actualizar el usuario.');
        }
    }

    public function destroy(User $usuario)
    {
        try {
            $usuario->delete();
            return redirect()->route('usuarios')->with('correcto', 'Usuario eliminado correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al eliminar usuario: ' . $e->getMessage());
            return redirect()->route('usuarios')->with('error', 'No se pudo eliminar el usuario.');
        }
    }
}