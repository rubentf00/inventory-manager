<?php

namespace App\Mail;

use App\Models\Equipo;
use App\Models\Transfer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;


class EquipoRecibido extends Mailable
{
    use Queueable, SerializesModels;

    public $equipo;
    public $transfer;
    public $confirmadoPor;

    public function __construct(Equipo $equipo, Transfer $transfer, $confirmadoPor)
    {
        $this->equipo = $equipo;
        $this->transfer = $transfer;
        $this->confirmadoPor = $confirmadoPor;
    }

    public function build()
    {
        return $this->subject('Equipo recibido: ' . $this->equipo->etiqueta)
            ->view('emails.equipo-recibido');
    }
}