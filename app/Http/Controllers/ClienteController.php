<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::withCount('tramites')->get();
        return view('clientes.index', compact('clientes'));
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
