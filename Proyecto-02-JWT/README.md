# Proyecto 02 — API Académica con JWT

**Curso:** Tecnologías y Sistemas Web III (ITI-621) — Unidad V: Seguridad y control en los servicios web
**Mecanismo:** JSON Web Token (JWT)
**Responsable:** Integrante 2 — *(escribir nombre completo)*
**Responsabilidad transversal:** Plantilla de colección Bruno (variables de entorno comunes)
**Stack:** Laravel 12 · PHP 8.2+ · PostgreSQL · Bruno · Fedora Linux

---

## 1. Descripción

API REST de consulta académica (estudiantes, materias y matrículas) protegida con **JWT**. El cliente se autentica una vez con correo y contraseña, recibe un token firmado y lo envía en cada petición con el header `Authorization: Bearer <token>`. El servidor valida la firma y la vigencia sin guardar sesión (autenticación *stateless*).

## 2. Justificación del paquete: `php-open-source-saver/jwt-auth`

- Es un fork mantenido de `tymon/jwt-auth`, que quedó sin mantenimiento activo y presenta problemas con versiones recientes de Laravel.
- Es compatible con Laravel 11+ y con PHP 8.x.
- Mantiene la misma API (`auth('api')->attempt()`, `refresh()`, `logout()`), lo que facilita la documentación existente.
- Incluye blacklist, refresh de tokens y configuración por `.env`.

## 3. Requisitos

- Fedora con PHP 8.2+ (`php-pgsql`, `php-mbstring`, `php-xml`), Composer y Git
- PostgreSQL 14+ (probado con 18.x)
- Bruno (cliente de API)

## 4. Instalación (Fedora)

```bash
# 1. Dependencias del sistema
sudo dnf install -y php php-cli php-pgsql php-mbstring php-xml php-process php-intl composer git unzip

# 2. Clonar el repositorio y entrar al proyecto
git clone https://github.com/MoOnBGR/Taller-Autenticacion-APIs.git
cd Taller-Autenticacion-APIs/Proyecto-02-JWT

# 3. Instalar dependencias PHP
composer install

# 4. Variables de entorno
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

### Base de datos (PostgreSQL)

```sql
CREATE USER taller_auth WITH PASSWORD 'TallerAuth2026';
ALTER USER taller_auth CREATEDB;
CREATE DATABASE auth_jwt OWNER taller_auth;
```

Configurar en `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=auth_jwt
DB_USERNAME=taller_auth
DB_PASSWORD=TallerAuth2026
DB_SCHEMA=public

JWT_TTL=60
JWT_REFRESH_TTL=20160
JWT_ALGO=HS256
JWT_BLACKLIST_ENABLED=true
```

> `pg_hba.conf` debe permitir autenticación `scram-sha-256` para `127.0.0.1/32`.

### Migrar y poblar datos

```bash
php artisan migrate --seed
php artisan serve --port=8002
```

**Usuario de prueba:** `admin@coopelesca.test` / `Taller2026!` (la contraseña se guarda hasheada).

## 5. Endpoints

Base URL: `http://localhost:8002/api` — enviar siempre `Accept: application/json`.

| Método | Ruta | Auth | Descripción |
|---|---|---|---|
| POST | `/login` | No | Valida credenciales y devuelve el JWT |
| POST | `/refresh` | Token | Emite un token nuevo (el anterior se invalida) |
| GET | `/me` | JWT | Usuario autenticado |
| POST | `/logout` | JWT | Invalida el token actual (blacklist) |
| GET | `/estudiantes` | JWT | Lista de estudiantes |
| GET | `/estudiantes/{id}` | JWT | Detalle de un estudiante |
| GET | `/materias` | JWT | Lista de materias |
| GET | `/matriculas` | JWT | Lista de matrículas |

### Ejemplo de login

```bash
curl -X POST http://localhost:8002/api/login \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"email":"admin@coopelesca.test","password":"Taller2026!"}'
```

Respuesta `200`:

```json
{
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "token_type": "bearer",
  "expires_in": 3600
}
```

## 6. Estrategia de expiración e invalidación

| Parámetro | Valor | Significado |
|---|---|---|
| `JWT_TTL` | 60 | El token de acceso vive 60 minutos |
| `JWT_REFRESH_TTL` | 20160 | Ventana de 14 días para renovar un token (incluso expirado) |
| `JWT_ALGO` | HS256 | Firma simétrica con `JWT_SECRET` |
| `JWT_BLACKLIST_ENABLED` | true | Los tokens cerrados o renovados no se pueden reutilizar |

- **Expiración:** al pasar `JWT_TTL`, el claim `exp` vence y el servidor responde `401`.
- **Refresh:** `POST /refresh` devuelve un token nuevo y deja el anterior en la blacklist.
- **Logout:** `auth('api')->logout()` agrega el identificador (`jti`) del token a la blacklist, almacenada en el *cache* de Laravel. Aunque el token no haya expirado, queda inutilizable.
- **Blacklist:** se activa con `JWT_BLACKLIST_ENABLED=true` en el `.env`. Requiere un cache persistente (por defecto `database`, ya migrado).
- **Ventaja y costo:** JWT evita consultar la base en cada petición, pero sin blacklist no se puede revocar antes de que expire; por eso se combina un TTL corto con blacklist.

## 7. Seguridad aplicada

- Contraseñas almacenadas con *hash* (cast `hashed` de Laravel).
- `.env` y `JWT_SECRET` fuera del repositorio (`.gitignore`).
- Respuestas `401` en JSON para token ausente, alterado, expirado o en blacklist.
- Recomendado producción: HTTPS obligatorio, TTL corto y rotación de `JWT_SECRET`.

## 8. Pruebas en Bruno

Colección: `Bruno/JWT/` · Exportación: `Bruno/JWT.postman_collection.json`
Environment `Local`: `base_url = http://localhost:8002/api`, `token`.

| # | Prueba | Esperado | Resultado |
|---|---|---|---|
| 1 | Login con credenciales válidas | 200 + `access_token` | ✅ |
| 2 | Login con contraseña incorrecta | 401 | ✅ |
| 3 | GET `/me` con JWT válido | 200 | ✅ |
| 4 | GET `/me` con un carácter del token alterado | 401 (firma inválida) | ✅ |
| 5 | GET `/me` sin header `Authorization` | 401 | ✅ |
| 6 | GET `/me` con token expirado (`JWT_TTL=1`) | 401 | ✅ |
| 7 | GET `/estudiantes` con JWT válido | 200 | ✅ |
| 8 | POST `/logout` y reutilizar el mismo token | 200, luego 401 (blacklist) | ✅ |
| 9 | POST `/refresh` | 200 + token nuevo | ✅ |

Capturas en: `Comparacion/Evidencias/jwt/`

### Capturas de evidencia

Las capturas están en `../Comparacion/Evidencias/jwt/`.

| Prueba | Captura |
|---|---|
| Login correcto (200 + token) | ![Login OK](../Comparacion/Evidencias/jwt/01-login-ok.png) |
| Login con contraseña incorrecta (401) | ![Login error](../Comparacion/Evidencias/jwt/02-login-clave-mala-401.png) |
| GET `/me` con JWT válido (200) | ![Me OK](../Comparacion/Evidencias/jwt/03-me-ok.png) |
| GET `/me` con token alterado (401) | ![Token alterado](../Comparacion/Evidencias/jwt/04-token-alterado-401.png) |
| GET `/me` sin header Authorization (401) | ![Sin header](../Comparacion/Evidencias/jwt/05-sin-header-401.png) |
| GET `/me` con token expirado (401) | ![Token expirado](../Comparacion/Evidencias/jwt/06-token-expirado-401.png) |
| GET `/estudiantes` con JWT (200) | ![Estudiantes](../Comparacion/Evidencias/jwt/07-estudiantes-200.png) |
| GET `/materias` con JWT (200) | ![Materias](../Comparacion/Evidencias/jwt/08-materias-200.png) |
| POST `/refresh` (200) | ![Refresh](../Comparacion/Evidencias/jwt/09-refresh-200.png) |
| POST `/logout` (200) | ![Logout](../Comparacion/Evidencias/jwt/10-logout-200.png) |
| Token usado tras logout (401, blacklist) | ![Blacklist](../Comparacion/Evidencias/jwt/11-logout-blacklist-401.png) |

## 9. Estructura relevante

```
Proyecto-02-JWT/
├── app/Http/Controllers/AuthController.php
├── app/Http/Controllers/EstudianteController.php
├── app/Models/User.php              # implementa JWTSubject
├── bootstrap/app.php                # rutas API y respuestas JSON
├── config/auth.php                  # guard "api" con driver jwt
├── config/jwt.php
├── database/seeders/UserSeeder.php
└── routes/api.php
```

## 10. Comparativa breve (aporte a la tabla del equipo)

| Criterio | JWT en este proyecto |
|---|---|
| Estado del servidor | Sin sesión; el token lleva la identidad |
| Revocación | Mediante blacklist (logout/refresh) |
| Expiración | 60 min configurable |
| Transporte | Header `Authorization: Bearer` |
| Complejidad | Media: requiere paquete, secreto y manejo de refresh |
| Riesgo principal | Robo del token hasta su expiración si no hay blacklist ni HTTPS |

## 11. Problemas encontrados y soluciones

- `Route [login] not defined` → se forzó respuesta JSON en `/api/*` en `bootstrap/app.php`.
- `could not find driver` → instalar `php-pgsql` en Fedora.
- Error de Lcobucci → usar `JWT_ALGO=HS256` y actualizar dependencias.
- `install:api` instala Sanctum → se creó `routes/api.php` manualmente para no mezclar mecanismos.
