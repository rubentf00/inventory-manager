@extends('errors.layout', [
    'code'    => 400,
    'title'   => 'Solicitud incorrecta',
    'message' => 'La petición que has enviado no se puede procesar. Comprueba los datos e inténtalo de nuevo.',
    'imagen'  => '400.png',
])