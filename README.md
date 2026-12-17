# Leasein · API de equipos

API REST en Laravel 12, PHP 8.2+ y PostgreSQL para consultar el inventario de alquiler y clasificar códigos pegados desde Excel. La [interfaz Vue](https://github.com/Carbocnito5443/leasein-reto-equipos-FRONT) se publica por separado.

## Inicio local

Necesitas Composer 2, PHP con `pdo_pgsql` y `mbstring`, y una base PostgreSQL vacía. Por ejemplo, crea `leasein_equipos` con `createdb -U postgres leasein_equipos`. Configura un usuario con permisos de migración sobre esa base.

1. Ejecuta `composer install`.
2. En PowerShell, ejecuta `Copy-Item .env.example .env`. En Bash, usa `cp .env.example .env`.
3. Configura `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env`.
4. Inicia la API.

```sh
php artisan key:generate
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

El seeder inserta 16 registros ficticios. Al repetirlo conserva los registros cuyo código ya existe.

## API

| Método | Ruta | Respuesta |
| --- | --- | --- |
| GET | `/up` | Comprobación de arranque de Laravel |
| GET | `/api/equipos` | Lista de equipos ordenada por código, con fecha ISO `AAAA-MM-DD` |
| POST | `/api/validar-equipos` | Listas `encontrados` y `no_encontrados` |

Cuerpo de ejemplo para el POST.

```json
{"codigos":["EQ001","EQ002","EQ999"]}
```

Respuesta esperada después del seeder.

```json
{"encontrados":["EQ001","EQ002"],"no_encontrados":["EQ999"]}
```

Cada valor se compara como subcadena literal, sin distinguir mayúsculas. Por ejemplo, `a12` encuentra `EQ-A12`. La respuesta conserva los valores consultados y su orden dentro de cada grupo. Se recortan espacios y se conserva la primera aparición de cada código. Se admiten hasta 500 valores de texto por petición, de hasta 64 caracteres por valor. Una petición inválida devuelve HTTP 422.

## Arquitectura

- `app/Domain/Equipos` define el equipo y el contrato de persistencia.
- `app/Application/Equipos` implementa los casos de uso de listado y validación.
- `app/Infrastructure/Equipos` consulta PostgreSQL con el Query Builder de Laravel.
- `app/Http` valida y traduce peticiones y respuestas. El binding del repositorio vive en `app/Providers/AppServiceProvider.php`.

## Pruebas

```powershell
composer test
Invoke-RestMethod 'http://127.0.0.1:8000/api/equipos'
Invoke-RestMethod 'http://127.0.0.1:8000/api/validar-equipos' -Method Post -ContentType 'application/json' -Body '{"codigos":["EQ001","EQ002","EQ999","a12"]}'
```

## Despliegue en Railway

1. Crea un servicio conectado a este repositorio y a una base PostgreSQL. Conserva la detección de PHP de Railpack y su comando de arranque.
2. Configura `APP_ENV=production`, `APP_DEBUG=false`, `LOG_CHANNEL=stderr`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync`, `DB_CONNECTION=pgsql` y las variables de conexión. Si tu proveedor PostgreSQL requiere TLS, configura `DB_SSLMODE=require`. Genera `APP_KEY` con `php artisan key:generate --show` y guárdala en las variables del servicio.
3. Configura `RAILPACK_PHP_ROOT_DIR=/app/public` y `RAILPACK_SKIP_MIGRATIONS=true`. Usa `php artisan migrate --force --seed` como Pre-Deploy Command de la demo y `/up` como Healthcheck Path.
4. Genera el dominio, úsalo como `APP_URL` y configura `FRONTEND_ORIGINS` con el origen HTTPS del proyecto Cloudflare Pages, sin ruta ni barra final. Para varios orígenes, sepáralos con comas.
5. Comprueba `/up`, `/api/equipos` y la validación desde Cloudflare Pages. La variable de la web se configura como `VITE_API_URL=https://tu-api.up.railway.app/api`.

[Despliegue Laravel](https://laravel.com/docs/12.x/deployment) · [PHP en Railpack](https://railpack.com/languages/php) · [Comando previo al despliegue](https://docs.railway.com/deployments/pre-deploy-command)
