<h2>Nuevo equipo asignado</h2>

<p>Se te ha asignado un nuevo equipo.</p>

<ul>
    <li><strong>Etiqueta:</strong> {{ $equipo->etiqueta }}</li>
    <li><strong>Categoría:</strong> {{ $equipo->categoria }}</li>
    <li><strong>Marca:</strong> {{ $equipo->marca ?? 'Sin indicar' }}</li>
    <li><strong>Modelo:</strong> {{ $equipo->modelo ?? 'Sin indicar' }}</li>
    <li><strong>Número de serie:</strong> {{ $equipo->numero_serie ?? 'Sin indicar' }}</li>
</ul>

<p>Por favor, revisa la ficha del equipo en la plataforma.</p>

<p>Si detectas algún error en los datos del equipo o necesitas soporte, contacta con el administrador o técnico responsable de la asignación.</p>

<p>Correo de contacto: <strong>{{ $asignador->email }}</strong></p>