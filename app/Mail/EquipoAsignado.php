<?php

namespace App\Mail;

use App\Models\Equipo;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EquipoAsignado extends Mailable
{
    use Queueable, SerializesModels;

    public $equipo;
    public $asignador;

    /**
     * Create a new message instance.
     */
    public function __construct(Equipo $equipo, User $asignador)
    {
        $this->equipo = $equipo;
        $this->asignador = $asignador;
    }

    /**
     * Get the message envelope.
     */
    public function build()
    {
        return $this->subject('Nuevo equipo asignado')
            ->view('emails.equipo-asignado');
    }

}
