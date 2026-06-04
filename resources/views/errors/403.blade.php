@extends('errors.layout', [
    'code'    => 403,
    'title'   => 'Acceso denegado',
    'message' => $exception->getMessage() ?: 'No tienes permiso para ver esta sección.',
    'imagen'  => '403.jpg',
])