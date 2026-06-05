<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Equipo;
use App\Models\User;

class Sede extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'direccion',
        'telefono',
        'observaciones',
        'es_tecnica',
    ];

    protected $casts = [
        'es_tecnica' => 'boolean',
    ];

    public function equipos()
    {
        return $this->hasMany(Equipo::class);
    }

    public function usuarios()
    {
        return $this->hasMany(User::class);
    }

    public function incidencias()
    {
        return $this->hasMany(\App\Models\Incidencia::class);
    }
}