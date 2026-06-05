<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incidencia extends Model
{
    public static array $tipos = [
        'fallo_tecnico' => 'Fallo técnico',
        'danado'        => 'Dañado',
        'no_enciende'   => 'No enciende',
        'otro'          => 'Otro',
    ];

    public static array $estadosActivos = [
        'pendiente_revision',
        'aceptada',
        'en_transito_taller',
        'en_taller',
        'en_reparacion',
    ];

    public static array $estadosFinales = [
        'resuelta',
        'rechazada',
        'baja',
    ];

    public static array $etiquetasEstado = [
        'pendiente_revision'   => 'Pendiente de revisión',
        'aceptada'             => 'Aceptada — pendiente envío al taller',
        'rechazada'            => 'Rechazada',
        'en_transito_taller'   => 'En tránsito al taller',
        'en_taller'            => 'En taller',
        'en_reparacion'        => 'En reparación',
        'resuelta'             => 'Resuelta',
        'baja'                 => 'Dada de baja',
    ];

    protected $fillable = [
        'equipo_id',
        'sede_id',
        'user_id',
        'tecnico_id',
        'tipo',
        'descripcion',
        'estado',
        'respuesta_tecnico',
        'fecha_recepcion_taller',
        'fecha_resolucion',
    ];

    protected $casts = [
        'fecha_recepcion_taller' => 'datetime',
        'fecha_resolucion'       => 'datetime',
    ];

    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tecnico()
    {
        return $this->belongsTo(User::class, 'tecnico_id');
    }

    public function etiquetaEstado(): string
    {
        return self::$etiquetasEstado[$this->estado] ?? $this->estado;
    }

    public function etiquetaTipo(): string
    {
        return self::$tipos[$this->tipo] ?? $this->tipo;
    }
}