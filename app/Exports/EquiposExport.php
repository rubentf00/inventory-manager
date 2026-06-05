<?php

namespace App\Exports;

use App\Models\Equipo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;



class EquiposExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        return Equipo::with('empleado')
            ->when(auth()->user()->hasRole('Tecnico') || auth()->user()->hasRole('Sede'), function ($query) {
                $query->where('sede_id', auth()->user()->sede_id);
            })
            ->when(!auth()->user()->hasRole('Tecnico') && !auth()->user()->hasRole('Sede') && $this->request->sede_id, function ($query) {
                $query->where('sede_id', $this->request->sede_id);
            })
            ->when($this->request->buscar, function ($query) {
                $buscar = $this->request->buscar;

                $query->where(function ($q) use ($buscar) {
                    $q->where('etiqueta', 'like', "%$buscar%")
                        ->orWhere('numero_serie', 'like', "%$buscar%")
                        ->orWhere('categoria', 'like', "%$buscar%")
                        ->orWhere('marca', 'like', "%$buscar%")
                        ->orWhere('modelo', 'like', "%$buscar%")
                        ->orWhere('estado', 'like', "%$buscar%");
                });
            })
            ->when($this->request->estado, function ($query) {
                $query->where('estado', $this->request->estado);
            })
            ->when($this->request->empleado_id, function ($query) {
                $query->where('empleado_id', $this->request->empleado_id);
            })
            ->when($this->request->ubicacion, function ($query) {
                $query->where('ubicacion', $this->request->ubicacion);
            })
            ->when($this->request->departamento, function ($query) {
                $query->where('departamento', $this->request->departamento);
            })
            ->orderBy('etiqueta')
            ->get()
            ->map(function ($equipo) {
                return [
                    $equipo->etiqueta,
                    $equipo->numero_serie,
                    $equipo->categoria,
                    $equipo->marca,
                    $equipo->modelo,
                    match ($equipo->estado) {
                        'en_uso' => 'En uso',
                        'en_almacen' => 'En almacén',
                        'en_reparacion' => 'En reparación',
                        'baja' => 'Dado de baja',
                        'en_transito' => 'En tránsito',
                        'pendiente_traspaso' => 'Pendiente de traspaso',
                        'pendiente_envio' => 'Pendiente de envío',
                        default => $equipo->estado
                    },
                    $equipo->sede->nombre ?? '—',
                    $equipo->ubicacion,
                    $equipo->fecha_compra,
                    $equipo->precio,
                    $equipo->garantia_meses,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Etiqueta',
            'Número de serie',
            'Categoría',
            'Marca',
            'Modelo',
            'Estado',
            'Sede',
            'Ubicación',
            'Fecha compra',
            'Precio',
            'Garantía'
        ];
    }
}
