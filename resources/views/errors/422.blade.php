@extends('errors.layout', [
    'code'    => 422,
    'title'   => 'Datos no válidos',
    'message' => 'Los datos enviados no superaron la validación. Revisa el formulario y corrígelos.',
    'imagen'  => '422.jpg', 
])