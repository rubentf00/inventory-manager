@extends('errors.layout', [
    'code'    => 503,
    'title'   => 'Servicio no disponible',
    'message' => 'La aplicación está en mantenimiento. Volverá a estar disponible en breve.',
    'imagen'  => '503.jpg',
])