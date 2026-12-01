# API Académica — Sanctum

Proyecto 01 del Taller de Autenticación APIs (ITI-621, UTN).
Mecanismo: **tokens personales con Laravel Sanctum**.

## Tecnologías
- Laravel 12 (se usa en lugar de Laravel 13 porque Laravel 13 aún no es versión estable; Laravel 12 es la versión actual sin advisories de seguridad).
- PHP 8.2+
- PostgreSQL 14+
- Laravel Sanctum 4
- Bruno como cliente de API (herramienta equivalente a Postman).

## Instalación

1. Clonar y entrar al proyecto:
   ```
   git clone https://github.com/MoOnBGR/Taller-Autenticacion-APIs.git
   cd Taller-Autenticacion-APIs/Proyecto-01-Sanctum
   ```

2. Instalar dependencias:
   ```
   composer install
   ```

3. Copiar `.env.example` a `.env` y ajustar las credenciales de PostgreSQL:
   ```
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=auth_sanctum
   DB_USERNAME=postgres
   DB_PASSWORD=tu_password
   ```

4. Crear la base en PostgreSQL:
   ```sql
   CREATE DATABASE auth_sanctum;
   ```

5. Generar la llave y migrar con datos de prueba:
   ```
   php artisan key:generate
   php artisan migrate --seed
   ```

6. Levantar el servidor:
   ```
   php artisan serve
   ```

## Credenciales de prueba
- Email: `admin@taller.cr`
- Password: `Taller2026`

## Endpoints

| Método | Ruta | Acceso | Descripción |
|---|---|---|---|
| POST | `/api/login` | Público | Autenticación por email + password |
| POST | `/api/logout` | Protegido | Revoca el token actual |
| GET | `/api/me` | Protegido | Devuelve el usuario autenticado |
| GET | `/api/estudiantes` | Protegido | Lista estudiantes |
| GET | `/api/estudiantes/{id}` | Protegido | Detalle de estudiante |
| POST | `/api/estudiantes` | Protegido | Crear estudiante |
| GET | `/api/materias` | Protegido | Lista materias |
| GET | `/api/matriculas` | Protegido | Lista matrículas con relaciones |

## Flujo Sanctum

1. El cliente envía email + password a `POST /api/login`.
2. Si son válidas, el servidor genera un token con `$user->createToken()->plainTextToken` y lo devuelve.
3. El cliente usa el token en cada request en el header `Authorization: Bearer <token>`.
4. El middleware `auth:sanctum` valida el token contra la tabla `personal_access_tokens`.
5. `POST /api/logout` elimina el token actual con `$user->currentAccessToken()->delete()`.

## Pruebas realizadas

Colección Bruno: `../Bruno/Sanctum/` (archivos `.bru` versionados en Git).
Evidencias: `../Comparacion/Evidencias/sanctum/`.

**Pruebas positivas:**
- Login con credenciales válidas → 200 + token
- GET `/me` con token válido → 200
- GET `/estudiantes`, `/materias`, `/matriculas` → 200
- GET `/estudiantes/{id}` → 200
- POST `/estudiantes` → 201

**Pruebas negativas:**
- Login con password incorrecto → 422
- GET `/estudiantes` sin token → 401
- GET `/estudiantes` con token inválido → 401
- Logout (200) seguido de GET `/me` → 401 (token revocado correctamente)

## Decisiones técnicas
- **Laravel 12** en lugar de Laravel 13 por disponibilidad de versión estable al momento del trabajo.
- **PostgreSQL** con una base por proyecto para mantener los 5 proyectos del taller independientes.
- **Bruno** como cliente de API en lugar de Postman, porque guarda las colecciones como archivos `.bru` versionables en Git junto al código.
- Las contraseñas se almacenan con `bcrypt` (hashing nativo de Laravel) mediante el cast `'password' => 'hashed'` del modelo `User`.
- Las rutas protegidas se agrupan con el middleware `auth:sanctum` en `routes/api.php`.

## Integrante responsable
Mariángel Artavia Rojas
