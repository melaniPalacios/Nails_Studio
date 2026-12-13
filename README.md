# Nails Studio

Aplicación web en Laravel para el agendamiento y gestión de citas de un salón de uñas, con interfaz pública para clientes y panel privado por enlace directo para empleadas (sin inicio de sesión).

## Requisitos
- PHP `^8.3`
- Composer
- Node.js y npm

## Instalación y configuración
1. Instalar dependencias:
   ```bash
   composer install
   npm install
   npm run build
   ```
2. Configurar variables de entorno y clave:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
3. Preparar la base de datos SQLite, migrar y cargar datos iniciales:
   ```bash
   New-Item -ItemType File -Path database/database.sqlite -Force
   php artisan migrate --seed
   ```
4. Iniciar el servidor local:
   ```bash
   php artisan serve
   ```

## Pruebas
```bash
php artisan test
```

## Rutas principales (Sprint 1 + Agendamiento)
- **Públicas**:
  - `/` — Catálogo estándar de servicios activos (precio fijo en COP y duración).
  - `/reservar` — Flujo público de agendamiento.
- **Privadas (acceso directo, sin enlaces desde la vista pública)**:
  - `/equipoNails` — Registro, listado y activación/desactivación de manicuristas.
  - `/jornadas` — Creación, filtrado, edición y eliminación de días y horarios laborales.

## Estado Sprint 1 (`18 SP`)
- **PBI-01 / PBI-02**: Catálogo estándar cargado con `ServicioSeeder`, precios en COP, duración en minutos y filtrado de activos en `/`.
- **PBI-16**: Registro, validación en servidor y activación/desactivación de manicuristas en `/equipoNails`.
- **PBI-17**: Asignación, filtrado, edición, eliminación y validación anti-cruces de jornadas laborales en `/jornadas`.
