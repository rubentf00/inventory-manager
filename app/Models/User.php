<?php

namespace App\Models;

use App\Models\Equipo;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Sede;
use App\Models\Departamento;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'ubicacion',
        'departamento',
        'sede_id',
        'departamento_id',
        'foto',
    ];

    public function equipos()
    {
        return $this->hasMany(Equipo::class, 'empleado_id');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class, 'sede_id');
    }

    public function departamentoRel()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

    public function incidenciasReportadas()
    {
        return $this->hasMany(\App\Models\Incidencia::class, 'user_id');
    }

    public function incidenciasAsignadas()
    {
        return $this->hasMany(\App\Models\Incidencia::class, 'tecnico_id');
    }

}
