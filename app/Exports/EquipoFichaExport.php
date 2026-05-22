<?php

namespace App\Exports;

use App\Models\Equipo;
use Maatwebsite\Excel\Concerns\FromArray;

class EquipoFichaExport implements FromArray
{
    protected $equipo;

    public function __construct(Equipo $equipo)
    {
        $this->equipo = $equipo->load('empleado');
    }

    public function array(): array
    {
        return [
            ['Campo', 'Valor'],
            ['Etiqueta interna', $this->equipo->etiqueta],
            ['Número de serie', $this->equipo->numero_serie],
            ['Categoría', $this->equipo->categoria],
            ['Marca', $this->equipo->marca],
            ['Modelo', $this->equipo->modelo],
            ['Estado', match ($this->equipo->estado) {
                'en_uso' => 'En uso',
                'en_almacen' => 'En almacén',
                'en_reparacion' => 'En reparación',
                'baja' => 'Dado de baja',
                'en_transito' => 'En tránsito',
                default => $this->equipo->estado
            }],
            ['Empleado asignado', $this->equipo->empleado->name ?? 'Sin asignar'],
            ['Ubicación', $this->equipo->ubicacion],
            ['Departamento', $this->equipo->departamento],
            ['Fecha compra', $this->equipo->fecha_compra],
            ['Precio', $this->equipo->precio],
            ['Garantía meses', $this->equipo->garantia_meses],
            ['Observaciones', $this->equipo->observaciones],
        ];
    }
}