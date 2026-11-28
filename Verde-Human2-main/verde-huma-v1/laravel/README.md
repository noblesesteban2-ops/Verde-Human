# Verde Human en Laravel

La aplicación Laravel está en esta carpeta. El sitio PHP original en la raíz se conserva sin cambios.

## Requisitos

- PHP 8.2 o superior con `pdo_mysql`, `mbstring`, `openssl` y `zip`.
- Composer 2.
- MySQL/MariaDB (por ejemplo, el servicio MySQL de XAMPP).

## Configurar MySQL

1. Enciende Apache y MySQL desde XAMPP.
2. En phpMyAdmin importa una sola vez `../bases de datos/verdehuman_v2.sql` si aún no existe `verde_human`.
3. En `.env`, comprueba `DB_CONNECTION=mysql`, `DB_DATABASE=verde_human`, `DB_USERNAME=root` y que `DB_PASSWORD` coincida con tu instalación.
4. No importes de nuevo el SQL sobre una base que ya tenga datos: el archivo de ejemplo empieza eliminando y recreando `verde_human`.

Laravel consulta las tablas existentes. **No ejecutes `php artisan migrate` contra `verde_human`**: las migraciones incluidas en Laravel no describen el esquema de Verde Human.

## Ejecutar

Desde esta carpeta, en la terminal de VS Code:

```powershell
composer install
php artisan serve
```

Abre <http://127.0.0.1:8000>. Si `.env` no existe, créalo copiando `.env.example` y luego ejecuta `php artisan key:generate`. No copies `.env.example` sobre un `.env` que ya tenga una `APP_KEY`.

## MVC aplicado al proyecto

- `app/Models/Plan.php` representa la tabla existente `plan`.
- `app/Http/Controllers/PlanController.php` consulta los planes disponibles.
- `resources/views/planes/index.blade.php` muestra el resultado en `/planes`.
- `routes/web.php` conecta `GET /planes` con el controlador.
- `.env` configura la conexión local; `.env.example` es solo una plantilla.

El inicio de sesión y el registro en la página principal usan la tabla `usuario`. Las contraseñas de registros antiguos en texto plano se convierten a hash seguro después de un inicio de sesión válido.
