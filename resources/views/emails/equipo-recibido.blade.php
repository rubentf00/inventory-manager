<h2>Equipo recibido en destino</h2>

<p>El siguiente equipo ha llegado correctamente a su sede de destino</p>

<ul>
    <li><strong>Etiqueta:</strong> {{ $equipo->etiqueta }}</li>
    <li><strong>Marca / Modelo:</strong> {{ $equipo->marca ?? '-' }} {{ $equipo->modelo ?? '' }}</li>
    <li><strong>Número de serie:</strong> {{ $equipo->numero_serie ?? 'Sin indicar' }}</li>
    <li><strong>Sede origen:</strong> {{ $transfer->fromSede->nombre ?? 'Sin sede' }}</li>
    <li><strong>Sede destino:</strong> {{ $transfer->toSede->nombre ?? 'Sin sede' }}</li>
    <li><strong>Confirmado por:</strong>{{ $confirmadoPor ? $confirmadoPor->name . ' (' . $confirmadoPor->email . ')' : 'Confirmado vía QR móvil' }})</li>
    <li><strong>Fecha:</strong> {{ now()->format('d/m/Y H:i') }}</li>

</ul>

<p>El equipo queda registrado como <strong>en uso</strong> en la sede de destino.</p>
