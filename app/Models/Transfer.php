<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Equipo;
use App\Models\User;
use App\Models\Sede;

class Transfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipo_id',
        'from_user_id',
        'to_user_id',
        'from_sede_id',
        'to_sede_id',
        'motivo',
        'fecha_traspaso',
        'estado',
        'qr_token',
        'qr_token_expires_at',
        'qr_token_used',
    ];

    protected $casts = [
        'qr_token_expires_at' => 'datetime',
        'qr_token_used' => 'boolean',
    ];

    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }

    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function fromSede()
    {
        return $this->belongsTo(Sede::class, 'from_sede_id');
    }

    public function toSede()
    {
        return $this->belongsTo(Sede::class, 'to_sede_id');
    }
}