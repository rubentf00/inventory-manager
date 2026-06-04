@extends('errors.layout', [
    'code'    => 404,
    'title'   => 'Página no encontrada',
    'message' => 'El recurso que buscas no existe o ha sido movido. Puede que el equipo ya haya sido dado de baja.',
    'imagen'  => '404.jpg', 
])