# CLAUDE.md — Prototipo La Comadre (proyecto de grado)

## Qué es este proyecto
Prototipo de sistema web para la gestión de pedidos, ventas y control de ingresos del
Restaurante «La Comadre» (propietario y Product Owner: Gonzalo Castro Cruz).
Autor: Fernando Rodriguez Ugarte. Scrum Master: Ing. Orlando Isaac Aguilera Zambrana.
Metodología: Scrum adaptado a desarrollo individual (sprints de 2 semanas).

Problema que resuelve: el cajero anota pedidos en un cuaderno y los vuelve a escribir en
una ficha para cocina. El sistema digitaliza el registro de pedidos y centraliza las ventas.
La ficha para cocina se imprime y se entrega en papel (no hay pantalla en cocina).
No incluye carrito de compras ni pagos en línea; el menú digital público es solo lectura.

## Tecnologías (no cambiar sin consultar)
- Laravel 13 (PHP 8.3+), patrón MVC.
- Vistas Blade renderizadas en el servidor. NO usar React, Vue, Inertia ni Livewire.
- CSS simple en `public/css/app.css` (sin Vite ni Node para la interfaz).
- PostgreSQL alojado en Supabase (conexión por Session pooler, puerto 5432).
  Solo Laravel se conecta a la base; no usar el cliente JS de Supabase ni su API REST.
- Pruebas con PHPUnit (`php artisan test`, SQLite en memoria).

## Convenciones
- Todo en español: nombres de tablas, columnas, rutas, vistas, mensajes y comentarios.
- Tablas: `usuarios`, `productos` (Sprint 1). Modelos: `Usuario`, `Producto`.
- Validación en Form Requests (`app/Http/Requests`) con mensajes en español.
- Control de rol SIEMPRE en el servidor con el middleware `rol:` (no solo ocultar botones).
- Rutas internas con middleware `auth` y `sin.cache`.
- Precios: numeric(10,2), mayores a 0, se muestran como `17,00 Bs` (accessor `precio_bs`).
- Los productos NUNCA se eliminan: se activan o desactivan.
- Contraseñas: solo cifradas (bcrypt, cast `hashed`). Nunca escribir contraseñas reales
  en el código; las cuentas iniciales leen ADMIN_PASSWORD y CAJERO_PASSWORD del `.env`.
- No subir ni mostrar el contenido del archivo `.env`.

## Roles
- Administrador (propietario): gestiona el menú, ve reportes y todo lo del cajero.
- Cajero: UNA cuenta compartida por los dos cajeros. Ve solo pedidos, ventas y fichas.
  Si intenta entrar a una página de administración, se le redirige a /inicio.

## Sprint 1 (01/12/2026 – 14/12/2026) — Acceso al sistema y gestión del menú
Historias: HU-01 Iniciar sesión, HU-02 Cerrar sesión, HU-03 Navegación según rol,
HU-04 Listar productos (buscador por nombre), HU-05 Registrar producto (nombre único,
categoría plato/bebida, precio > 0, queda activo), HU-06 Modificar nombre/categoría,
HU-07 Actualizar precio, HU-08 Activar/desactivar (sin eliminar).

Sprint Backlog → dónde está en el código:
- T-01 Proyecto Laravel + conexión Supabase → `.env`
- T-02 Migración usuarios + seeder → `database/migrations/0001_01_01_000000_create_users_table.php`, `database/seeders/UsuarioSeeder.php`
- T-03 Vista de login → `resources/views/auth/login.blade.php`
- T-04 Autenticación → `app/Http/Controllers/Auth/LoginController.php`
- T-05 Cierre de sesión → `LoginController@salir`, `app/Http/Middleware/SinCache.php`
- T-06 Middleware de rol → `app/Http/Middleware/VerificarRol.php`, `routes/web.php`
- T-07 Plantilla con menú lateral → `resources/views/layouts/app.blade.php`
- T-08 Migración y modelo productos → `database/migrations/2026_12_01_000001_create_productos_table.php`, `app/Models/Producto.php`
- T-09 a T-13 → `app/Http/Controllers/ProductoController.php`, `resources/views/productos/*`
- T-14 Pruebas P-01 a P-10 → `tests/Feature/Sprint1Test.php`

## Próximos sprints (no implementar todavía salvo que se pida)
- Sprint 2: pedidos, detalle de pedido (copia nombre y precio del producto al registrar),
  ventas y ficha imprimible para cocina. Solo productos activos aparecen en pedidos.
- Después: cierre diario/jornada, reportes (productos más vendidos), menú digital público.

## Comandos útiles
- `php artisan serve` → abrir http://localhost:8000
- `php artisan migrate` / `php artisan db:seed`
- `php artisan test`
- `php artisan route:list`

## Cómo quiero que trabajes
- Explícame los cambios en español y de forma sencilla (soy principiante).
- Antes de cambios grandes, muéstrame un plan.
- Después de cambiar código, ejecuta `php artisan test` y dime el resultado.
- Relaciona cada cambio con su HU y tarea (T-xx) para documentarlo en mi Capítulo III.
