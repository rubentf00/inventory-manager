# Sistema de Inventariado — Sagrera Canarias S.A.

Aplicación web desarrollada en Laravel 11 para gestionar el inventario de dispositivos informáticos de una empresa. Permite controlar equipos, asignarlos a sedes y empleados, hacer traspasos entre sedes y exportar informes.

---

## Requisitos

- PHP 8.2 o superior
- Composer
- MySQL
- Node.js y npm

---

## Instalación

### 1. Clonar el repositorio

```bash
git clone <url-del-repositorio>
cd inventario
```

### 2. Instalar dependencias PHP

```bash
composer install
```

### 3. Instalar dependencias JavaScript

```bash
npm install
npm run build
```

### 4. Configurar el entorno

```bash
cp .env.example .env
php artisan key:generate
```

Edita el `.env` y configura la base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventario
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Configurar la sede técnica

En el `.env`, añade el ID de la sede que actuará como sede técnica (la que gestiona los traspasos). Por defecto es `1`:

```env
SEDE_TECNICA_ID=1
```

### 6. Crear la base de datos y ejecutar las migraciones

```bash
php artisan migrate --seed
```

El seeder crea los tres roles del sistema: `Administrador`, `Tecnico` y `Sede`.

### 7. Crear el enlace de almacenamiento

```bash
php artisan storage:link
```

### 8. Crear el primer usuario administrador

```bash
php artisan tinker
```

```php
$user = App\Models\User::create([
    'name'     => 'Admin',
    'email'    => 'admin@ejemplo.com',
    'password' => bcrypt('password'),
]);
$user->assignRole('Administrador');
```

### 9. Arrancar el servidor

```bash
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`.

---

## Configuración del correo

Por defecto el `.env.example` usa `MAIL_MAILER=log`, lo que hace que los emails se escriban en `storage/logs/laravel.log` en lugar de enviarse. Para producción, configura un mailer real (SMTP, Mailgun, etc.) en el `.env`.

---

## Roles y permisos

| Rol | Acceso |
|---|---|
| **Administrador** | Control total: usuarios, equipos, sedes, categorías, departamentos, traspasos e informes |
| **Tecnico** | Gestiona equipos y traspasos de su sede. No puede tocar usuarios ni configuración |
| **Sede** | Ve y solicita traspasos de los equipos de su sede. No puede crear ni editar equipos |

---

## Funcionalidades

### Gestión de equipos
CRUD completo de dispositivos informáticos. Cada equipo guarda etiqueta interna única, número de serie, categoría, marca, modelo, estado, sede, ubicación, departamento, fecha de compra, precio, garantía y observaciones. Los equipos no se borran físicamente, se marcan como **baja** y pueden restaurarse.

### Traspasos entre sedes
Sistema de traspasos con flujo de aprobación:
1. La sede origen solicita el traspaso → queda en **pendiente**.
2. Administrador o Técnico lo aprueba → pasa a **pendiente de envío**.
3. La sede origen confirma el envío físico → el equipo queda **en tránsito**.
4. La sede destino confirma la llegada → el traspaso queda **completado**.

Cada traspaso queda registrado en el historial del equipo.

### Informes y exportaciones
- Listado de equipos filtrable por estado, sede, ubicación y departamento.
- Exportación a **Excel** y **PDF** desde el listado de equipos.
- Exportación de la ficha individual de cada equipo a Excel y PDF.

### Extras
- Subida de foto para cada equipo y para el perfil de usuario.
- Generación de código **QR** por equipo (descarga en SVG).
- Notificaciones por email al asignar un equipo o confirmar una llegada.
- Dashboard con buscador global y contador de traspasos pendientes.
- Páginas de error personalizadas (400, 401, 402, 403, 404, 405, 419, 422, 429, 500, 503).

---

## Paquetes principales

| Paquete | Uso |
|---|---|
| `laravel/breeze` | Autenticación (login, registro, recuperación de contraseña) |
| `spatie/laravel-permission` | Roles y permisos |
| `maatwebsite/excel` | Exportación a Excel |
| `barryvdh/laravel-dompdf` | Exportación a PDF |
| `simplesoftwareio/simple-qrcode` | Generación de códigos QR |
| `blade-ui-kit/blade-heroicons` | Iconos SVG |
| `intervention/image` | Procesamiento de imágenes |

---

## Estructura relevante

```
app/
├── Exports/          # Clases de exportación Excel
├── Http/Controllers/ # Controladores de la aplicación
├── Mail/             # Clases de email
├── Models/           # Modelos Eloquent
config/
└── inventario.php    # Configuración custom (sede_tecnica_id)
database/
├── migrations/       # Migraciones de la base de datos
└── seeders/          # Seeder de roles
resources/views/
├── equipos/          # Vistas de equipos
├── transfers/        # Vistas de traspasos
├── usuarios/         # Vistas de usuarios
├── informes/         # Plantillas PDF de informes
├── emails/           # Plantillas de email
└── errors/           # Páginas de error personalizadas
```
