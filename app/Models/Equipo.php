<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int $id
 * @property int|null $empleado_id
 * @property string $etiqueta
 * @property string $estado
 * @property string|null $foto
 * @property int|null $sede_id
 */
class Equipo extends Model
{
    use HasFactory;

    protected $fillable = [
        'etiqueta',
        'numero_serie',
        'categoria',
        'marca',
        'modelo',
        'estado',
        'empleado_id',
        'ubicacion',
        'departamento',
        'fecha_compra',
        'precio',
        'garantia_meses',
        'observaciones',
        'foto',
        'categoria_id',
        'sede_id',
        'departamento_id',
    ];

    public function empleado()
    {
        return $this->belongsTo(User::class, 'empleado_id');
    }

    public function transfers()
    {
        return $this->hasMany(Transfer::class);
    }

    public function categoriaRel()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class, 'sede_id');
    }

    public function departamentoRel()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

    public function incidencias()
    {
        return $this->hasMany(Incidencia::class);
    }

    public function incidenciaAbierta()
    {
        return $this->hasOne(Incidencia::class)
            ->whereIn('estado', Incidencia::$estadosActivos)
            ->latest();
    }

    public function ultimaIncidencia()
    {
        return $this->hasOne(Incidencia::class)->latest();
    }

}