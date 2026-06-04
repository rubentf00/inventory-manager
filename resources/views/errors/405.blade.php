@extends('errors.layout', [
    'code'    => 405,
    'title'   => 'Método no permitido',
    'message' => 'Esta acción no está permitida en esta ruta. Si el problema persiste, contacta con el administrador.',
    'imagen'  => '405.jpg', 
])