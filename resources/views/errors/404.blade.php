@extends('errors.layout', [
    'code'    => 404,
    'title'   => 'Página no encontrada',
    'message' => 'El recurso que buscas no existe o ha sido movido. Si se trata de un equipo, puede ser que haya sido dado de baja.',
    'imagen'  => '404.jpg', 
])