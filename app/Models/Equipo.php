<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

/**
 * @property int $id
 * @property int|null $empleado_id
 * @property string $etiqueta
 * @property string $estado
 * @property string|null $foto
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
    ];

    public function empleado()
    {
        return $this->belongsTo(User::class, 'empleado_id');
    }

    public function transfers()
    {
        return $this->hasMany(Transfer::class);
    }

}