<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Equipo;
use App\Models\User;

class Transfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipo_id',
        'from_user_id',
        'to_user_id',
        'motivo',
        'fecha_traspaso',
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
}