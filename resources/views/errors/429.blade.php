@extends('errors.layout', [
    'code'    => 429,
    'title'   => 'Demasiadas solicitudes',
    'message' => 'Has realizado demasiadas peticiones en poco tiempo. Espera unos segundos antes de continuar.',
    'imagen'  => '429.jpg',
])