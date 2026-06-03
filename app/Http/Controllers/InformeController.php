<?php

namespace App\Http\Controllers;

use App\Exports\EquiposExport;
use App\Models\Equipo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class InformeController extends Controller
{
    public function exportExcel(Request $request)
    {
        return Excel::download(
            new EquiposExport($request),
            'informe_equipos.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $equipos = Equipo::with('empleado')
            ->when(auth()->user()->hasRole('Tecnico') || auth()->user()->hasRole('Sede'), function ($query) {
                $query->where('sede_id', auth()->user()->sede_id);
            })
            ->when(!auth()->user()->hasRole('Tecnico') && !auth()->user()->hasRole('Sede') && $request->sede_id, function ($query) use ($request) {
                $query->where('sede_id', $request->sede_id);
            })
            ->when($request->buscar, function ($query) use ($request) {
                $buscar = $request->buscar;

                $query->where(function ($q) use ($buscar) {
                    $q->where('etiqueta', 'like', "%{$buscar}%")
                        ->orWhere('numero_serie', 'like', "%{$buscar}%")
                        ->orWhere('categoria', 'like', "%{$buscar}%")
                        ->orWhere('marca', 'like', "%{$buscar}%")
                        ->orWhere('modelo', 'like', "%{$buscar}%")
                        ->orWhere('estado', 'like', "%{$buscar}%");
                });
            })
            ->when($request->estado, function ($query) use ($request) {
                $query->where('estado', $request->estado);
            })
            ->when($request->empleado_id, function ($query) use ($request) {
                $query->where('empleado_id', $request->empleado_id);
            })
            ->when($request->ubicacion, function ($query) use ($request) {
                $query->where('ubicacion', $request->ubicacion);
            })
            ->when($request->departamento, function ($query) use ($request) {
                $query->where('departamento', $request->departamento);
            })
            ->orderBy('etiqueta')
            ->get();

        $pdf = Pdf::loadView('informes.equipos_pdf', compact('equipos'));

        return $pdf->download('informe_equipos.pdf');
    }
}