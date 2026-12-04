<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        // 1. Capturamos lo que el usuario escribió en la cajita del buscador
        $buscar = $request->buscar;

        // 2. Verificamos si el usuario escribió algo para buscar
        if ($buscar) {
            // 3. Si escribió algo, busca en la tabla 'clientes' si coincide con el DNI/RUC O con el nombre
            // También cuenta cuántos trámites tiene cada cliente con withCount('tramites')
            $clientes = Cliente::withCount('tramites')
                ->where('dni_ruc', 'like', '%' . $buscar . '%')
                ->orWhere('nombre', 'like', '%' . $buscar . '%')
                ->orderBy('id', 'desc')
                ->get();
        } else {
            // 4. Si el buscador está vacío, trae a todos los clientes ordenados del más reciente al más antiguo
            $clientes = Cliente::withCount('tramites')
                ->orderBy('id', 'desc')
                ->get();
        }

        // 5. Enviamos la lista de clientes encontrados y el texto buscado hacia la vista
        return view('clientes.index', compact('clientes', 'buscar'));
    }
    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'dni_ruc' => 'required|string|max:20|unique:clientes,dni_ruc',
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|string|max:100',
            'telefono' => 'required|string|max:20',
            'correo' => 'nullable|email|max:255',
        ]);

        try {
            Cliente::create($data);
            return redirect()->route('clientes')->with('correcto', 'Solicitante registrado correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al guardar cliente: ' . $e->getMessage());
            return redirect()->route('clientes')->with('error', 'No se pudo registrar el solicitante.');
        }
    }
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $data = $request->validate([
            'dni_ruc'  => 'required|string|max:20|unique:clientes,dni_ruc,' . $cliente->id,
            'tipo'     => 'required|string|max:100',
            'nombre'   => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
            'correo'   => 'nullable|email|max:255',
        ]);

        try {
            $cliente->update($data);

            return redirect()->route('clientes')
                ->with('success', 'Datos del cliente actualizados correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al actualizar cliente: ' . $e->getMessage());

            return back()->withInput()
                ->with('error', 'No se pudo actualizar el cliente.');
        }
    }

    public function destroy(Cliente $cliente)
    {
        try {
            if ($cliente->tramites()->exists()) {
                return redirect()->route('clientes')
                    ->with('error', 'No se puede eliminar este cliente porque tiene trámites registrados.');
            }

            $cliente->delete();

            return redirect()->route('clientes')
                ->with('success', 'Cliente eliminado correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al eliminar cliente: ' . $e->getMessage());

            return redirect()->route('clientes')
                ->with('error', 'Ocurrió un error al intentar eliminar el cliente.');
        }
    }
}
