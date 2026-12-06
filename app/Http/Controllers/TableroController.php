<?php

namespace App\Http\Controllers;

use App\Models\TableroNota;
use Illuminate\Http\Request;

class TableroController extends Controller
{
    public function escribir(Request $request)
    {
        $fechaSeleccionada = $request->input('fecha', now()->toDateString());

        $generales = TableroNota::where('tipo', 'general')
            ->latest()
            ->get();

        $porFecha = TableroNota::where('tipo', 'fecha')
            ->whereDate('fecha', '<=', $fechaSeleccionada)
            ->where(function ($q) use ($fechaSeleccionada) {
                $q->whereDate('fecha_fin', '>=', $fechaSeleccionada)
                    ->orWhere(function ($q2) use ($fechaSeleccionada) {
                        $q2->whereNull('fecha_fin')
                            ->whereDate('fecha', $fechaSeleccionada);
                    });
            })
            ->latest()
            ->get();

        $pruebasSoftware = TableroNota::where('tipo', 'pruebas_software')
            ->whereDate('fecha', '<=', $fechaSeleccionada)
            ->where(function ($q) use ($fechaSeleccionada) {
                $q->whereDate('fecha_fin', '>=', $fechaSeleccionada)
                    ->orWhere(function ($q2) use ($fechaSeleccionada) {
                        $q2->whereNull('fecha_fin')
                            ->whereDate('fecha', $fechaSeleccionada);
                    });
            })
            ->latest()
            ->get();

        return view('tablero.escribir', compact(
            'generales',
            'porFecha',
            'pruebasSoftware',
            'fechaSeleccionada'
        ));
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'titulo'    => 'nullable|string|max:150',
            'contenido' => 'required|string',
            'tipo'      => 'required|in:general,fecha,pruebas_software',
            'fecha'     => 'required_if:tipo,fecha,pruebas_software|nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha',
        ]);

        $esPorFecha = in_array($request->tipo, [
            'fecha',
            'pruebas_software'
        ]);

        TableroNota::create([
            'titulo'    => $request->titulo,
            'contenido' => $request->contenido,
            'tipo'      => $request->tipo,
            'fecha'     => $esPorFecha ? $request->fecha : null,
            'fecha_fin' => $esPorFecha
                ? ($request->fecha_fin ?: $request->fecha)
                : null,
        ]);

        return back()->with('success', 'Información agregada al tablero.');
    }

    public function actualizar(Request $request, $id)
    {
        $request->validate([
            'titulo'    => 'nullable|string|max:150',
            'contenido' => 'required|string',
            'tipo'      => 'required|in:general,fecha,pruebas_software',
            'fecha'     => 'required_if:tipo,fecha,pruebas_software|nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha',
        ]);

        $nota = TableroNota::findOrFail($id);

        $esPorFecha = in_array($request->tipo, [
            'fecha',
            'pruebas_software'
        ]);

        $nota->update([
            'titulo'    => $request->titulo,
            'contenido' => $request->contenido,
            'tipo'      => $request->tipo,
            'fecha'     => $esPorFecha ? $request->fecha : null,
            'fecha_fin' => $esPorFecha
                ? ($request->fecha_fin ?: $request->fecha)
                : null,
        ]);

        return back()->with('success', 'Información actualizada correctamente.');
    }

    public function eliminar($id)
    {
        TableroNota::findOrFail($id)->delete();

        return back()->with('success', 'Registro eliminado.');
    }

    public function mostrar(Request $request)
    {
        $fechaSeleccionada = $request->input(
            'fecha',
            now()->toDateString()
        );

        $fechaSistema = now()->toDateString();

        return view('tablero.mostrar', compact(
            'fechaSeleccionada',
            'fechaSistema'
        ));
    }

    public function obtenerDatos(Request $request)
    {
        $fecha = $request->input('fecha', now()->toDateString());

        $generales = TableroNota::where('tipo', 'general')
            ->latest()
            ->get(['id', 'titulo', 'contenido']);

        $porFecha = TableroNota::where('tipo', 'fecha')
            ->whereDate('fecha', '<=', $fecha)
            ->where(function ($q) use ($fecha) {
                $q->whereDate('fecha_fin', '>=', $fecha)
                    ->orWhere(function ($q2) use ($fecha) {
                        $q2->whereNull('fecha_fin')
                            ->whereDate('fecha', $fecha);
                    });
            })
            ->latest()
            ->get(['id', 'titulo', 'contenido', 'fecha', 'fecha_fin']);

        $pruebasSoftware = TableroNota::where('tipo', 'pruebas_software')
            ->whereDate('fecha', '<=', $fecha)
            ->where(function ($q) use ($fecha) {
                $q->whereDate('fecha_fin', '>=', $fecha)
                    ->orWhere(function ($q2) use ($fecha) {
                        $q2->whereNull('fecha_fin')
                            ->whereDate('fecha', $fecha);
                    });
            })
            ->latest()
            ->get(['id', 'titulo', 'contenido', 'fecha', 'fecha_fin']);

        return response()->json([
            'generales'       => $generales,
            'porFecha'        => $porFecha,
            'pruebasSoftware' => $pruebasSoftware,
            'hora'            => now()->format('h:i:s A'),
            'fechaActual'     => now()->toDateString(),
        ]);
    }
}