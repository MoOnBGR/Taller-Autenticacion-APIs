# Proyecto 04 — API Key (`api-academica-apikey`)

API REST de gestión académica (Laravel 12) cuyo acceso se controla mediante **API Key**.
Escenario: un sistema externo consulta la información académica; cada aplicación integradora
tiene su propia clave, que se puede desactivar.

## Requisitos

- PHP 8.2 o superior con extensiones `pdo_pgsql`, `pgsql`, `openssl`, `mbstring`, `curl`, `fileinfo`
- Composer
- PostgreSQL 14+ con la base `auth_apikey`

## Instalación

```bash
cd Proyecto-04-API-Key
composer install
cp .env.example .env
php artisan key:generate
```

Editar `.env` con los datos de la base de datos:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=auth_apikey
DB_USERNAME=postgres
DB_PASSWORD=<contraseña local>
```

```bash
php artisan migrate --seed
php artisan serve --port=8004
```

La API queda en `http://127.0.0.1:8004/api`.

## Cómo se genera, usa y revoca la API Key

**Generar** (la clave se muestra una sola vez en consola):

```bash
php artisan apiclient:create "Sistema Biblioteca"
```

La clave tiene 64 caracteres aleatorios (`Str::random(64)`). En la base de datos solo se
guarda su hash `SHA-256`; no se puede recuperar.

**Usar** (siempre por HTTPS fuera del entorno local):

```http
GET /api/materias
X-API-Key: <clave>
Accept: application/json
```

**Desactivar / reactivar:**

```bash
php artisan apiclient:disable 1
php artisan apiclient:disable 1 --enable
```

## Rutas

| Método | Ruta | Acceso | Descripción |
|---|---|---|---|
| GET | `/` | Público | Página de bienvenida de Laravel |
| GET | `/api/status` | Público | Comprobación de que la API responde |
| GET | `/api/me` | API Key | Identidad de la aplicación autenticada |
| GET | `/api/materias` | API Key | Listar materias |
| GET | `/api/estudiantes` | API Key | Listar estudiantes |
| GET | `/api/estudiantes/{id}` | API Key | Consultar un estudiante |
| POST | `/api/estudiantes` | API Key | Registrar un estudiante |
| GET | `/api/matriculas` | API Key | Listar matrículas |

`login` y `logout` no existen como rutas: la API Key identifica a una aplicación, no a una
persona. El equivalente de *login* es `apiclient:create` y el de *logout* es `apiclient:disable`.

## Códigos de respuesta

| Código | Cuándo |
|---|---|
| 200 / 201 | Consulta correcta / estudiante creado |
| 401 | Falta el encabezado `X-API-Key`, la clave no existe o está desactivada |
| 404 | Recurso inexistente |
| 422 | Error de validación |
| 429 | Se superó el límite de solicitudes |

## Medidas de seguridad

- Clave aleatoria de 64 caracteres; solo se guarda el hash SHA-256 y se muestra una única vez.
- El hash está oculto en el modelo (`$hidden`), así que ninguna respuesta lo devuelve.
- Middleware propio `ValidateApiKey` (`app/Http/Middleware`), registrado con el alias `api.key`.
- Clave inexistente, incorrecta o desactivada → 401 con el mismo mensaje (no revela cuál fue el caso).
- Rate limiting: 120 solicitudes/min por IP y 60 solicitudes/min por API Key.
- Registro de uso (cliente, método, ruta, IP) sin guardar la clave ni el encabezado en los logs; se actualiza `ultimo_uso_at`.
- Secretos solo en `.env` (no se sube a Git); `.env.example` sin valores sensibles.
- La API Key debe enviarse siempre por HTTPS.

## Pruebas

La colección de Bruno está en `Bruno/API-Key/` y su exportación en
`Bruno/API-Key.postman_collection.json`. Las capturas están en
`Comparacion/Evidencias/apikey/`.

| Prueba | Resultado esperado |
|---|---|
| `/materias` con clave válida | 200 |
| `/materias` sin encabezado | 401 |
| `/materias` con clave incorrecta | 401 |
| Desactivar la clave y repetir | 401 |
| Clave de otra aplicación | 200 (y la clave desactivada sigue en 401) |
| `/` y `/api/status` sin clave | 200 |
| `/me` con clave válida | 200, sin la clave en la respuesta |
| `POST /estudiantes` válido / inválido | 201 / 422 |

## Decisiones técnicas

- Se usa Laravel 12 por acuerdo del equipo (Laravel 11 tiene advisories de seguridad); el enunciado permite justificar la diferencia con Laravel 13.
- El proyecto vive en `Proyecto-04-API-Key/` y se identifica como `api-academica-apikey` (`APP_NAME` y nombre en `composer.json`).
- No se instaló Sanctum: se registró `routes/api.php` a mano en `bootstrap/app.php` para no mezclar guards.
- Se protegen todas las rutas académicas (no solo `/materias`) para cumplir con la regla de proteger la información académica.
- SHA-256 es suficiente para el hash porque la clave ya es aleatoria y de alta entropía; no hace falta un hash lento como bcrypt.
