# Cooperativa La LUPE (Versión Laravel)

Versión migrada a estructura estándar de **Laravel** manteniendo exactamente el mismo diseño simple con Bootstrap 5.

## Requisitos
- PHP >= 8.2 (incluye XAMPP PHP)
- Composer
- MySQL / MariaDB (por ejemplo desde XAMPP)

## Instalación rápida

1. Instalar las dependencias de Laravel:
   ```bash
   composer install
   ```

2. Generar la clave de la aplicación (si `.env` aún no tiene `APP_KEY`):
   ```bash
   php artisan key:generate
   ```

3. Crear la base de datos `cooperativa_lupe_laravel` en MySQL (o verificar los datos de conexión en `.env`) y ejecutar migraciones + datos iniciales:
   ```bash
   php artisan migrate --seed
   ```

4. Iniciar el servidor de desarrollo:
   ```bash
   php artisan serve
   ```
   Luego abrir en el navegador: `http://127.0.0.1:8000`
