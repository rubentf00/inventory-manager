<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Departamento;
use App\Models\Equipo;
use App\Models\Sede;
use App\Models\Transfer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InventarioDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->limpiarDatosDemo();

            $categorias = $this->crearCategorias();
            $departamentos = $this->crearDepartamentos();
            $sedes = $this->crearSedes();
            $usuarios = $this->crearUsuarios($sedes, $departamentos);
            $equipos = $this->crearEquipos($sedes, $departamentos, $categorias, $usuarios);
            $this->crearHistorialTraspasos($equipos, $sedes, $usuarios);
        });
    }

    private function limpiarDatosDemo(): void
    {
        Transfer::where('motivo', 'like', '[DEMO]%')->delete();
        Equipo::where('etiqueta', 'like', 'DEMO-%')->delete();
        User::where('email', 'like', '%@demo.local')->delete();
    }

    private function crearCategorias(): array
    {
        $datos = [
            ['PC sobremesa', 'Equipos fijos destinados al trabajo diario en oficina.'],
            ['Portátil', 'Equipos portátiles para movilidad y teletrabajo.'],
            ['Monitor', 'Pantallas para puestos de trabajo.'],
            ['Impresora', 'Equipos de impresión para oficinas y sedes.'],
            ['Tablet', 'Dispositivos móviles para gestión comercial o inventario.'],
            ['Teléfono móvil', 'Móviles corporativos asignados a empleados.'],
            ['Switch', 'Equipos de red interna.'],
            ['Router', 'Dispositivos de conexión y distribución de red.'],
            ['Punto de acceso WiFi', 'Equipos para ampliar cobertura inalámbrica.'],
            ['SAI/UPS', 'Sistemas de alimentación ininterrumpida.'],
        ];

        $categorias = [];

        foreach ($datos as [$nombre, $observaciones]) {
            $categorias[$nombre] = Categoria::firstOrCreate(
                ['nombre' => $nombre],
                ['observaciones' => $observaciones]
            );
        }

        return $categorias;
    }

    private function crearDepartamentos(): array
    {
        $datos = [
            ['Informática', 'Gestión y mantenimiento de equipos informáticos.'],
            ['Administración', 'Gestión documental y facturación.'],
            ['Ventas', 'Equipos asignados al personal de venta.'],
            ['Atención al cliente', 'Puestos de atención y soporte al cliente.'],
            ['Almacén', 'Control de stock y logística interna.'],
            ['Marketing', 'Diseño, campañas y redes sociales.'],
            ['Dirección', 'Equipos asignados a gerencia.'],
            ['Mantenimiento', 'Reparaciones y mantenimiento interno.'],
        ];

        $departamentos = [];

        foreach ($datos as [$nombre, $observaciones]) {
            $departamentos[$nombre] = Departamento::firstOrCreate(
                ['nombre' => $nombre],
                ['observaciones' => $observaciones]
            );
        }

        return $departamentos;
    }

    private function crearSedes(): array
    {
        $datos = [
            ['OFICINA CENTRAL', 'C/. Rufino, 9, 38320 La Laguna', '922671962', 'Oficina central general de la empresa.'],
            ['SERVICIO TÉCNICO', 'C/. Rufino, 9, 38320 La Laguna', '922653003', 'Sede usada para reparaciones y revisiones.'],
            ['LA CUESTA', 'Camino de las Mantecas, s/n, La Laguna', '922647751', 'Sede secundaria Tenerife.'],
            ['ADEJE', 'Av. Barranco las Torres, s/n, Adeje', '922711618', 'Sede secundaria Tenerife sur.'],
            ['LA OROTAVA', 'C/. Villa de Madrid, 1, La Orotava', '922332552', 'Sede norte de Tenerife.'],
            ['TELDE', 'C/. Agustín Iturbide, s/n, Telde', '928131922', 'Sede Gran Canaria.'],
            ['FUERTEVENTURA', 'C/. Virgen de la Peña, 131, Puerto del Rosario', '928000001', 'Sede Fuerteventura.'],
        ];

        $sedes = [];

        foreach ($datos as [$nombre, $direccion, $telefono, $observaciones]) {
            $sedes[$nombre] = Sede::firstOrCreate(
                ['nombre' => $nombre],
                compact('direccion', 'telefono', 'observaciones')
            );
        }

        return $sedes;
    }

    private function crearUsuarios(array $sedes, array $departamentos): array
    {
        $password = Hash::make('password');

        $datos = [
            ['Administrador Demo', 'admin@demo.local', null, null, 'Administrador'],
            ['Técnico Demo', 'tecnico@demo.local', 'SERVICIO TÉCNICO', 'Informática', 'Tecnico'],
            ['Sede La Cuesta Demo', 'lacuesta@demo.local', 'LA CUESTA', 'Ventas', 'Sede'],
            ['Sede Adeje Demo', 'adeje@demo.local', 'ADEJE', 'Atención al cliente', 'Sede'],
            ['Sede Orotava Demo', 'orotava@demo.local', 'LA OROTAVA', 'Administración', 'Sede'],
            ['Sede Telde Demo', 'telde@demo.local', 'TELDE', 'Almacén', 'Sede'],
            ['Sede Fuerteventura Demo', 'fuerteventura@demo.local', 'FUERTEVENTURA', 'Ventas', 'Sede'],
        ];

        $usuarios = [];

        foreach ($datos as [$name, $email, $sedeNombre, $departamentoNombre, $rol]) {
            $sede = $sedeNombre ? $sedes[$sedeNombre] : null;
            $departamento = $departamentoNombre ? $departamentos[$departamentoNombre] : null;

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => $password,
                    'ubicacion' => $sede?->nombre,
                    'sede_id' => $sede?->id,
                    'departamento' => $departamento?->nombre,
                    'departamento_id' => $departamento?->id,
                ]
            );

            if (! $user->hasRole($rol)) {
                $user->assignRole($rol);
            }

            $usuarios[$email] = $user;
        }

        return $usuarios;
    }

    private function crearEquipos(array $sedes, array $departamentos, array $categorias, array $usuarios): array
    {
        $ubicaciones = ['Recepción', 'Mostrador', 'Administración', 'Almacén', 'Sala de reuniones', 'Despacho', 'Taller', 'Zona de caja'];

        $plantillas = [
            ['Portátil', 'Lenovo', 'ThinkPad E14 Gen 5', 949.99, 36],
            ['Portátil', 'HP', 'ProBook 450 G10', 879.00, 36],
            ['PC sobremesa', 'Dell', 'OptiPlex 7010', 699.00, 36],
            ['Monitor', 'Acer', 'V246HQL', 129.99, 24],
            ['Impresora', 'Brother', 'MFC-L2710DW', 219.00, 24],
            ['Tablet', 'Samsung', 'Galaxy Tab A9', 199.00, 24],
            ['Teléfono móvil', 'Xiaomi', 'Redmi Note 13', 229.00, 24],
            ['Switch', 'TP-Link', 'TL-SG108', 32.99, 24],
            ['Router', 'MikroTik', 'hEX S', 69.00, 24],
            ['Punto de acceso WiFi', 'Ubiquiti', 'UniFi U6+', 119.00, 24],
            ['SAI/UPS', 'Salicru', 'SPS 900 One', 89.00, 24],
        ];

        $sedeNombres = ['LA CUESTA', 'ADEJE', 'LA OROTAVA', 'TELDE', 'FUERTEVENTURA', 'OFICINA CENTRAL'];
        $departamentoNombres = ['Informática', 'Administración', 'Ventas', 'Atención al cliente', 'Almacén', 'Marketing', 'Dirección'];
        $estados = ['en_uso', 'en_almacen', 'en_reparacion', 'baja'];
        $equipos = [];
        $contador = 1;

        foreach ($sedeNombres as $sedeNombre) {
            foreach ($plantillas as [$categoriaNombre, $marca, $modelo, $precio, $garantia]) {
                $sede = $sedes[$sedeNombre];
                $departamentoNombre = $departamentoNombres[$contador % count($departamentoNombres)];
                $departamento = $departamentos[$departamentoNombre];
                $categoria = $categorias[$categoriaNombre];
                $prefijo = strtoupper(substr(preg_replace('/[^A-Z]/', '', $categoriaNombre), 0, 4));
                $estado = $estados[$contador % count($estados)];

                $equipo = Equipo::create([
                    'etiqueta' => 'DEMO-' . $prefijo . '-' . str_pad((string) $contador, 4, '0', STR_PAD_LEFT),
                    'numero_serie' => 'SNDEMO' . now()->format('Y') . str_pad((string) $contador, 5, '0', STR_PAD_LEFT),
                    'categoria' => $categoria->nombre,
                    'categoria_id' => $categoria->id,
                    'marca' => $marca,
                    'modelo' => $modelo,
                    'estado' => $estado,
                    'empleado_id' => $estado === 'en_uso' ? $this->usuarioDeSede($usuarios, $sedeNombre)?->id : null,
                    'ubicacion' => $ubicaciones[$contador % count($ubicaciones)],
                    'sede_id' => $sede->id,
                    'departamento' => $departamento->nombre,
                    'departamento_id' => $departamento->id,
                    'fecha_compra' => now()->subDays(rand(40, 900))->toDateString(),
                    'precio' => $precio,
                    'garantia_meses' => $garantia,
                    'observaciones' => 'Equipo demo generado para mostrar listados, filtros, historial y estadísticas.',
                ]);

                $equipos[] = $equipo;
                $contador++;
            }
        }

        return $equipos;
    }

    private function crearHistorialTraspasos(array $equipos, array $sedes, array $usuarios): void
    {
        $tecnico = $usuarios['tecnico@demo.local'];
        $servicioTecnico = $sedes['SERVICIO TÉCNICO'];
        $motivosSalida = ['[DEMO] Avería detectada en revisión interna.', '[DEMO] Equipo enviado a servicio técnico.', '[DEMO] Solicitud de revisión por mal funcionamiento.', '[DEMO] Mantenimiento preventivo.'];
        $motivosVuelta = ['[DEMO] Reparación completada.', '[DEMO] Equipo revisado y devuelto.', '[DEMO] Sustitución de componente realizada.', '[DEMO] Diagnóstico finalizado sin incidencias.'];

        foreach (array_slice($equipos, 0, 28) as $index => $equipo) {
            $fechaSalida = Carbon::now()->subDays(60 - $index);
            $fechaVuelta = (clone $fechaSalida)->addDays(rand(1, 6));
            $usuarioSede = $this->usuarioDeSedePorId($usuarios, $equipo->sede_id);

            Transfer::create([
                'equipo_id' => $equipo->id,
                'from_user_id' => $usuarioSede?->id,
                'to_user_id' => $tecnico->id,
                'from_sede_id' => $equipo->sede_id,
                'to_sede_id' => $servicioTecnico->id,
                'motivo' => $motivosSalida[$index % count($motivosSalida)],
                'fecha_traspaso' => $fechaSalida,
                'estado' => $index % 9 === 0 ? 'rechazado' : 'completado',
                'created_at' => $fechaSalida,
                'updated_at' => $fechaSalida,
            ]);

            if ($index % 9 !== 0) {
                Transfer::create([
                    'equipo_id' => $equipo->id,
                    'from_user_id' => $tecnico->id,
                    'to_user_id' => $usuarioSede?->id,
                    'from_sede_id' => $servicioTecnico->id,
                    'to_sede_id' => $equipo->sede_id,
                    'motivo' => $motivosVuelta[$index % count($motivosVuelta)],
                    'fecha_traspaso' => $fechaVuelta,
                    'estado' => 'completado',
                    'created_at' => $fechaVuelta,
                    'updated_at' => $fechaVuelta,
                ]);
            }
        }

        foreach (array_slice($equipos, 28, 6) as $index => $equipo) {
            $usuarioSede = $this->usuarioDeSedePorId($usuarios, $equipo->sede_id);
            $fecha = Carbon::now()->subDays(5 - $index);

            Transfer::create([
                'equipo_id' => $equipo->id,
                'from_user_id' => $usuarioSede?->id,
                'to_user_id' => $tecnico->id,
                'from_sede_id' => $equipo->sede_id,
                'to_sede_id' => $servicioTecnico->id,
                'motivo' => '[DEMO] Traspaso pendiente de aprobación para pruebas.',
                'fecha_traspaso' => $fecha,
                'estado' => 'pendiente',
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ]);

            $equipo->update(['estado' => 'pendiente_traspaso']);
        }
    }

    private function usuarioDeSede(array $usuarios, string $sedeNombre): ?User
    {
        return match ($sedeNombre) {
            'LA CUESTA' => $usuarios['lacuesta@demo.local'] ?? null,
            'ADEJE' => $usuarios['adeje@demo.local'] ?? null,
            'LA OROTAVA' => $usuarios['orotava@demo.local'] ?? null,
            'TELDE' => $usuarios['telde@demo.local'] ?? null,
            'FUERTEVENTURA' => $usuarios['fuerteventura@demo.local'] ?? null,
            default => null,
        };
    }

    private function usuarioDeSedePorId(array $usuarios, ?int $sedeId): ?User
    {
        foreach ($usuarios as $usuario) {
            if ($usuario->sede_id === $sedeId && $usuario->hasRole('Sede')) {
                return $usuario;
            }
        }

        return null;
    }
}
