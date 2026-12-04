<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\Oficina;
use App\Models\Tramite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentoController extends Controller
{
    public function index(Request $request)
    {
        // 1. Obtenemos el ID de la oficina del usuario que inició sesión
        $oficinaId = Auth::user()->oficina_id ?? null;

        // 2. Filtramos los movimientos dirigidos a su oficina usando if / else
        if ($oficinaId) {
            $movimientos = Movimiento::where('oficina_destino_id', $oficinaId)
                ->orderBy('id', 'desc')
                ->get();

            // Traemos las demás oficinas para derivar el documento
            $oficinas = Oficina::where('id', '!=', $oficinaId)->get();
        } else {
            // Si el usuario no tiene oficina_id configurada, mostramos todos los movimientos
            $movimientos = Movimiento::orderBy('id', 'desc')
                ->get();

            $oficinas = Oficina::all();
        }

        // 3. Enviamos los datos a la vista de documentos
        return view('documentos.index', compact('movimientos', 'oficinas'));
    }
    // Método para derivar o archivar un documento desde la bandeja
    public function derivar(Request $request, $id)
    {
        // 1. Validamos los datos básicos del formulario
        $request->validate([
            'oficina_destino_id' => 'required|exists:oficinas,id',
            'proveido' => 'required|string|max:500',
            'archivo_respuesta' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:5120',
        ]);

        // 2. Buscamos el movimiento actual y lo marcamos como "derivado"
        $movimientoActual = Movimiento::findOrFail($id);
        $movimientoActual->estado_movimiento = 'derivado';
        $movimientoActual->save();

        // 3. Si adjuntaron un archivo de respuesta, lo guardamos en storage/app/public/respuestas
        $rutaArchivo = null;
        if ($request->hasFile('archivo_respuesta')) {
            $rutaArchivo = $request->file('archivo_respuesta')->store('respuestas', 'public');
        }

        // 4. Creamos el nuevo movimiento hacia la oficina destino elegida
        $nuevoMovimiento = new Movimiento();
        $nuevoMovimiento->tramite_id = $movimientoActual->tramite_id;
        $nuevoMovimiento->oficina_origen_id = Auth::user()->oficina_id;
        $nuevoMovimiento->oficina_destino_id = $request->oficina_destino_id;
        $nuevoMovimiento->user_id = Auth::id();
        $nuevoMovimiento->proveido = $request->proveido;
        $nuevoMovimiento->archivo_respuesta = $rutaArchivo;
        $nuevoMovimiento->estado_movimiento = 'pendiente';
        $nuevoMovimiento->save();

        // 5. Actualizamos el estado general del trámite a "en_proceso"
        $tramite = Tramite::find($movimientoActual->tramite_id);
        if ($tramite) {
            $tramite->estado = 'en_proceso';
            $tramite->save();
        }

        return redirect()->route('documentos')->with('correcto', 'Documento derivado correctamente.');
    }
    // Método para finalizar o aprobar un trámite en la oficina actual
    public function finalizar(Request $request, $id)
    {
        // 1. Buscamos el movimiento actual en la bandeja
        $movimientoActual = Movimiento::findOrFail($id);

        // 2. Cambiamos el estado del movimiento a 'archivado' (ya fue atendido)
        $movimientoActual->estado_movimiento = 'archivado';

        // Si escribieron alguna observación final, la guardamos; si no, ponemos una por defecto
        if ($request->proveido) {
            $movimientoActual->proveido = $request->proveido;
        } else {
            $movimientoActual->proveido = 'Trámite atendido y finalizado';
        }
        $movimientoActual->save();

        // 3. Buscamos el trámite principal y cambiamos su estado a 'finalizado'
        $tramite = Tramite::find($movimientoActual->tramite_id);
        if ($tramite) {
            $tramite->estado = 'finalizado';
            $tramite->save();
        }

        // 4. Redirigimos de vuelta a la bandeja con mensaje de confirmación
        return redirect()->route('documentos')->with('correcto', 'Trámite finalizado correctamente.');
    }
}
