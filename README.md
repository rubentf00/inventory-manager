# Inventory Management System
 
Web application built with Laravel 11 to manage a company's IT device inventory. It lets you track equipment, assign it to sites and employees, transfer devices between sites and export reports.

![Admin dashboard](docs/screenshots/dashboard.png)

---
 
## Requirements
 
- PHP 8.2 or higher
- Composer
- MySQL
- Node.js and npm
 
---
 
## Installation
 
### 1. Clone the repository
 
```bash
git clone <repository-url>
cd inventario
```
 
### 2. Install PHP dependencies
 
```bash
composer install
```
 
### 3. Install JavaScript dependencies
 
```bash
npm install
npm run build
```
 
### 4. Set up the environment
 
```bash
cp .env.example .env
php artisan key:generate
```
 
Edit the `.env` file and configure the database:
 
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventario
DB_USERNAME=root
DB_PASSWORD=
```
 
### 5. Set the technical site
 
In the `.env` file, add the ID of the site that will act as the technical site (the one that manages transfers). The default is `1`:
 
```env
SEDE_TECNICA_ID=1
```
 
### 6. Create the database and run the migrations
 
```bash
php artisan migrate --seed
```
 
The seeder creates the system's three roles: `Administrador` (Administrator), `Tecnico` (Technician) and `Sede` (Site).
 
### 6b. (Optional) Load demo data

```bash
php artisan db:seed --class=InventarioDemoSeeder
```

This creates sample sites, departments, categories, devices and users. You can log in with **admin@demo.local** / **password**.

### 7. Create the storage link
 
```bash
php artisan storage:link
```
 
### 8. Create the first administrator user
 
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
 
### 9. Start the server
 
```bash
php artisan serve
```
 
The application will be available at `http://localhost:8000`.
 
---
 
## Mail configuration
 
By default, `.env.example` uses `MAIL_MAILER=log`, so emails are written to `storage/logs/laravel.log` instead of being sent. For production, set up a real mailer (SMTP, Mailgun, etc.) in the `.env` file.
 
---
 
## Roles and permissions
 
| Role | Access |
|---|---|
| **Administrador** (Administrator) | Full control: users, equipment, sites, categories, departments, transfers and reports |
| **Tecnico** (Technician) | Manages equipment and transfers for their site. Cannot change users or settings |
| **Sede** (Site) | Views its site's equipment and requests transfers. Cannot create or edit equipment |
 
---
 
## Features
 
### Equipment management
Full CRUD for IT devices. Each device stores a unique internal tag, serial number, category, brand, model, status, site, location, department, purchase date, price, warranty and notes. Devices are never physically deleted: they are marked as **retired** and can be restored.
 
### Transfers between sites
Transfer system with an approval workflow:
1. The origin site requests the transfer → it becomes **pending**.
2. An Administrator or Technician approves it → it becomes **pending shipment**.
3. The origin site confirms the physical shipment → the device is **in transit**.
4. The destination site confirms arrival → the transfer is **completed**.
 
Every transfer is recorded in the device's history.
 
### Reports and exports
- Device list filterable by status, site, location and department.
- Export to **Excel** and **PDF** from the device list.
- Export of each device's individual record to Excel and PDF.
 
### Extras
- Photo upload for each device and for user profiles.
- **QR code** generation for each device (SVG download).
- Email notifications when a device is assigned or an arrival is confirmed.
- Dashboard with global search and a pending-transfers counter.
- Custom error pages (400, 401, 402, 403, 404, 405, 419, 422, 429, 500, 503).
 
---
 
## Main packages
 
| Package | Purpose |
|---|---|
| `laravel/breeze` | Authentication (login, registration, password recovery) |
| `spatie/laravel-permission` | Roles and permissions |
| `maatwebsite/excel` | Excel export |
| `barryvdh/laravel-dompdf` | PDF export |
| `simplesoftwareio/simple-qrcode` | QR code generation |
| `blade-ui-kit/blade-heroicons` | SVG icons |
| `intervention/image` | Image processing |
 
---
 
## Project structure
 
```
app/
├── Exports/          # Excel export classes
├── Http/Controllers/ # Application controllers
├── Mail/             # Email classes
├── Models/           # Eloquent models
config/
└── inventario.php    # Custom configuration (sede_tecnica_id)
database/
├── migrations/       # Database migrations
└── seeders/          # Role seeder
resources/views/
├── equipos/          # Equipment views
├── transfers/        # Transfer views
├── usuarios/         # User views
├── informes/         # PDF report templates
├── emails/           # Email templates
└── errors/           # Custom error pages
```
 
