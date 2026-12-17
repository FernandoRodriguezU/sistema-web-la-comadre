# Guía paso a paso — Sprint 1 en Visual Studio Code (Windows)

> "Visual Studio Code" (VS Code) es el editor gratuito; no es lo mismo que "Visual Studio".
> Esta guía usa VS Code.
> **Nunca pegues contraseñas, el archivo `.env` ni la contraseña de Supabase en ningún chat.**

## Paso 1. Instalar VS Code
1. Descarga desde https://code.visualstudio.com e instala.
2. En el instalador marca **"Agregar a PATH"** y **"Abrir con Code"** (menú contextual).

## Paso 2. Instalar PHP y Composer
1. Clic derecho en Inicio → **Terminal (Administrador)** o **PowerShell (Administrador)**.
2. Pega este comando (es el oficial de Laravel) y pulsa Enter:
   ```powershell
   Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
   ```
3. **Cierra la terminal y abre una nueva** (normal, no hace falta administrador). Verifica:
   ```powershell
   php -v
   composer -V
   ```
4. Verifica que PHP pueda hablar con PostgreSQL:
   ```powershell
   php -m | findstr pgsql
   ```
   Debe mostrar `pdo_pgsql` y `pgsql`. Si no muestra nada:
   - Ejecuta `php --ini` y abre el archivo que dice "Loaded Configuration File".
   - Busca `;extension=pdo_pgsql` y `;extension=pgsql` y **borra el `;`** del inicio. Guarda.
   - Abre una terminal nueva y repite `php -m | findstr pgsql`.

(Opcional pero recomendado) Instala **Git** desde https://git-scm.com para guardar versiones.

## Paso 3. Crear la carpeta del proyecto
En una terminal normal:
```powershell
mkdir C:\Proyectos
cd C:\Proyectos
composer create-project laravel/laravel lacomadre
code lacomadre
```
El último comando abre la carpeta en VS Code. (También puedes: VS Code → **Archivo → Abrir carpeta…** → `C:\Proyectos\lacomadre`.)
Si VS Code pregunta "¿Confías en los autores?", elige **Sí, confío**.

## Paso 4. Extensiones de VS Code
Abre Extensiones (`Ctrl+Shift+X`) e instala:
- **Laravel** (oficial, de Laravel)
- **PHP Intelephense**
- **Claude Code** (de Anthropic)
- (Opcional) **Spanish Language Pack**

## Paso 5. Base de datos en Supabase
1. Entra a https://supabase.com → **New project**. Región: la más cercana (por ejemplo São Paulo).
2. Escribe una contraseña de base de datos y **guárdala en un lugar seguro** (no en el chat).
3. Con el proyecto creado, pulsa **Connect** (arriba) → elige **Session pooler**.
   Ahí verás host, puerto (5432), base (`postgres`) y usuario (`postgres.xxxxx`).
   Usa el *Session pooler* porque funciona en redes IPv4 (la conexión directa suele fallar en Windows/redes de casa).

## Paso 6. Copiar el código del Sprint 1
1. Descomprime `sprint1-lacomadre.zip`.
2. Copia **todo lo que está dentro** de la carpeta `sprint1-lacomadre` y pégalo dentro de `C:\Proyectos\lacomadre`.
   Cuando Windows pregunte, elige **Reemplazar los archivos**.
3. Borra estos dos archivos (ya no se usan, se reemplazan por `Usuario`):
   - `app\Models\User.php`
   - `database\factories\UserFactory.php`

## Paso 7. Configurar el archivo .env
1. En VS Code abre `.env` (está en la raíz del proyecto).
2. Abre `env-agregar.txt` y copia su contenido al `.env`, **reemplazando** las líneas `DB_...` que ya existen
   (y `APP_NAME`, `APP_LOCALE`).
3. Rellena los valores entre `< >` con los datos de Supabase y elige las contraseñas del admin y del cajero.
4. Guarda. El `.env` nunca se comparte ni se sube a GitHub (ya está en `.gitignore`).

## Paso 8. Crear las tablas y ejecutar
Abre la terminal de VS Code (**Terminal → Nueva terminal**) y ejecuta en orden:
```powershell
php artisan config:clear
php artisan migrate
php artisan db:seed
php artisan test
php artisan serve
```
- `migrate` crea las tablas `usuarios`, `productos`, `sessions`, etc. en Supabase
  (puedes verlas en Supabase → **Table Editor**).
- `db:seed` crea las cuentas admin y cajero y 5 productos de ejemplo.
- `test` ejecuta las pruebas P-01 a P-10 (deben salir 20 en verde).
- `serve` levanta el sistema: abre **http://localhost:8000** e ingresa con `admin` y la contraseña que pusiste.
  Para detenerlo: `Ctrl+C` en la terminal.

### Errores comunes
- `could not find driver` → falta activar `pdo_pgsql` (Paso 2.4).
- `password authentication failed` → revisa `DB_USERNAME` (debe ser `postgres.xxxxx`) y `DB_PASSWORD`.
- `Network is unreachable` / timeout → estás usando la conexión directa; usa el host del **Session pooler**.
- `Falta ADMIN_PASSWORD...` al hacer seed → completa esas líneas en `.env` y ejecuta `php artisan config:clear`.

## Paso 9. Claude Code como agente de IA en tu proyecto
1. Requisitos: VS Code 1.94 o más reciente y un plan de pago de Claude (Pro o superior).
2. Con la extensión **Claude Code** instalada, abre cualquier archivo del proyecto y pulsa el **ícono naranja (estrella)**
   arriba a la derecha del editor. Elige **Claude.ai subscription** e inicia sesión en el navegador.
3. El archivo **`CLAUDE.md`** (ya copiado en la raíz del proyecto) le da a Claude el contexto de tu tesis y del Sprint 1.
   Claude lo lee solo al empezar cada conversación. Si cambias algo del proyecto, actualízalo ahí.
4. Para aprender, cambia el modo de permisos a **Manual** (en el cuadro de mensaje) para aprobar cada cambio.
5. Prueba con mensajes como:
   - "Lee CLAUDE.md y explícame cómo funciona el inicio de sesión del Sprint 1."
   - "Ejecuta las pruebas y dime cuáles pasan."
   - "Explícame la migración de productos para describirla en mi Capítulo III."
   - "Prepárame un plan para el Sprint 2 (pedidos) sin escribir código todavía."
6. Nunca le pegues contraseñas ni el contenido del `.env`.

## Paso 10. Evidencias para tu documento
- Capturas: login, inicio del administrador, inicio del cajero, lista de productos, registrar, editar.
- La migración de productos (`database/migrations/2026_12_01_000001_create_productos_table.php`) sirve como figura del modelo de datos.
- La salida de `php artisan test` sirve como evidencia de la tarea T-14.
