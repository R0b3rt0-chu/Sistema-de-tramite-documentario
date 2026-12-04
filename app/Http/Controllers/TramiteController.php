<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Tramite;
use App\Models\Movimiento;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TramiteController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->buscar;

        if ($buscar) {
            // 1. Busca si el texto es el DNI/RUC de algún cliente
            $cliente = Cliente::where('dni_ruc', $buscar)->first();

            if ($cliente) {
                // Si encontró el DNI de Roberto, trae todos los trámites de Roberto
                $tramites = Tramite::where('cliente_id', $cliente->id)
                    ->orderBy('id', 'desc')
                    ->get();
            } else {
                // Si no es un DNI, busca por código de expediente (ej: code1)
                $tramites = Tramite::where('codigo_expediente', 'like', '%' . $buscar . '%')
                    ->orderBy('id', 'desc')
                    ->get();
            }
        } else {
            // Si el buscador está vacío, muestra todos
            $tramites = Tramite::orderBy('id', 'desc')->get();
        }

        return view('tramites.index', compact('tramites', 'buscar'));
    }
    public function create()
    {
        $clientes = Cliente::get();
        return view('tramites.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        // 1. Validamos los datos que llegan desde el formulario de registro de trámite
        $data = $request->validate([
            'codigo_expediente' => 'required|string|max:100|unique:tramites,codigo_expediente',
            'cliente_id' => 'required|integer|exists:clientes,id',
            'tipo_tramite' => 'required|string|max:150',
            'asunto' => 'required|string|max:255',
            'folios' => 'nullable|integer|min:1',
            'archivo_adjunto' => 'nullable|string|max:255',
        ]);

        try {
            // 2. Guardamos el nuevo trámite y lo almacenamos en la variable $tramite
            $tramite = Tramite::create($data);

            // 3. Obtenemos la oficina del usuario actual (si tiene oficina_id la usamos; si no, queda en null)
            $oficinaActualId = Auth::user()->oficina_id ?? null;

            if ($oficinaActualId) {
                // 4. Creamos el movimiento inicial en la tabla 'movimientos' para que figure en Documentos
                $movimiento = new Movimiento();
                $movimiento->tramite_id = $tramite->id;
                $movimiento->oficina_origen_id = $oficinaActualId;
                $movimiento->oficina_destino_id = $oficinaActualId;
                $movimiento->user_id = Auth::id();
                $movimiento->proveido = 'Registro inicial de expediente en bandeja';
                $movimiento->estado_movimiento = 'pendiente';
                $movimiento->save();
            } else {
                // Si el usuario aún no tiene oficina_id asignada, igual registramos el movimiento sin oficina
                $movimiento = new Movimiento();
                $movimiento->tramite_id = $tramite->id;
                $movimiento->oficina_origen_id = null;
                $movimiento->oficina_destino_id = null;
                $movimiento->user_id = Auth::id();
                $movimiento->proveido = 'Registro inicial (usuario sin oficina asignada)';
                $movimiento->estado_movimiento = 'pendiente';
                $movimiento->save();
            }

            return redirect()->route('tramites')->with('correcto', 'Trámite registrado correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al guardar trámite: ' . $e->getMessage());
            return redirect()->route('tramites')->with('error', 'No se pudo registrar el trámite. Inténtalo nuevamente.');
        }
    }
}
