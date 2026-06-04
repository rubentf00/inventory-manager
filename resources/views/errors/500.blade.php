@extends('errors.layout', [
    'code'    => 500,
    'title'   => 'Error interno del servidor',
    'message' => 'Algo ha fallado en el servidor. El equipo técnico ya está al tanto. Inténtalo más tarde.',
    'imagen'  => '500.jpg', 
])