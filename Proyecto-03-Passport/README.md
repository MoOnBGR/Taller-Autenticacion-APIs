# Proyecto 03 - OAuth 2.0 con Laravel Passport
 
API REST de gestión académica (estudiantes, materias y matrículas) protegida con **OAuth 2.0** mediante **Laravel Passport**, usando el flujo **Client Credentials**.
 
- **Tecnología:** Laravel 13, PHP 8.3+, PostgreSQL, Laravel Passport
- **Mecanismo:** OAuth 2.0, flujo Client Credentials con scopes
- **Pruebas:** colección Bruno en `../Bruno/Passport` y exportación Postman
- **Evidencias:** `../Comparacion/Evidencias/passport/`
---
 
## 1. Escenario de integración
 
Una aplicación externa llamada **Sistema de Biblioteca** necesita consultar información de estudiantes de la institución. No actúa en nombre de una persona: es un sistema que se comunica con otro sistema. Obtiene un token de acceso del servidor de autorización y lo usa para consumir la API.
 
### Roles OAuth 2.0 en este proyecto
 
| Pregunta | Respuesta en este proyecto |
|---|---|
| ¿Quién es el propietario del recurso? | La institución educativa, dueña de los datos académicos. En Client Credentials el propio cliente actúa como propietario del recurso, porque no interviene un usuario final. |
| ¿Quién es el cliente OAuth? | La aplicación **Sistema de Biblioteca**, registrada en la tabla `oauth_clients`. |
| ¿Quién emite el token? | El servidor de autorización de Passport, que vive en esta misma aplicación Laravel y expone `POST /oauth/token`. |
| ¿Qué representa el token de acceso? | Un JWT firmado con la llave privada de Passport. Identifica al cliente (claim `sub` = id del cliente), indica los scopes concedidos (`scopes`) y su vigencia (`iat`, `exp`, `jti`). |
| ¿Qué permisos concede el scope? | Cada scope autoriza una operación concreta sobre un recurso. Ver tabla de scopes más abajo. |
| ¿Cómo se protege el recurso? | Las rutas de la API pasan por el middleware `EnsureClientIsResourceOwner`, que valida firma, expiración, revocación y que el token tenga los scopes que exige la ruta. |
 
### Flujo elegido y justificación
 
Se eligió **Client Credentials** porque:
 
1. El consumidor es una aplicación (servidor a servidor), no una persona.
2. No hay un usuario que deba aprobar el acceso en una pantalla de autorización.
3. El cliente puede guardar su `client_secret` de forma segura en su servidor, por lo que es un cliente confidencial.
No se utilizó **Resource Owner Password Credentials (Password Grant)**, porque el taller indica no usarlo en soluciones nuevas y las recomendaciones actuales de OAuth 2.0 lo desaconsejan. Tampoco se usó Authorization Code, que está pensado para cuando una persona delega acceso a una aplicación de terceros.
 
---
 
## 2. Requisitos
 
- PHP 8.3 o superior
- Composer
- PostgreSQL con una base de datos vacía (`auth_passport`)
- Extensiones PHP: `pdo_pgsql`, `pgsql`, `openssl`, `mbstring`, `curl`, `fileinfo` y **`sodium`** (requerida por Passport)
- Bruno (o Postman) para las pruebas
---
 
## 3. Instalación y ejecución
 
Desde la raíz del repositorio:
 
```bash
cd Proyecto-03-Passport
composer install
cp .env.example .env
php artisan key:generate
```
 
Edita `.env` con los datos de tu PostgreSQL:
 
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=auth_passport
DB_USERNAME=postgres
DB_PASSWORD=tu_contraseña
DB_SCHEMA=public
 
# Vigencia del access token en segundos (3600 = 1 hora)
PASSPORT_TOKEN_TTL_SECONDS=3600
```
 
Migra, carga datos de prueba y genera las llaves de Passport:
 
```bash
php artisan migrate:fresh
php artisan db:seed --class=AcademicoSeeder
php artisan passport:keys
```
 
> Las llaves `oauth-private.key` y `oauth-public.key` **no se suben a Git**. Cada máquina debe generarlas con `php artisan passport:keys`. Si el token se firma con una llave y se valida con otra, la API responderá 401.
 
Crea el cliente OAuth de prueba:
 
```bash
php artisan passport:client --client
```
 
Cuando pregunte el nombre, escribe `Sistema de Biblioteca`. El comando muestra el **Client ID** y el **Client Secret**. **El secret solo se muestra una vez**: guárdalo en un lugar seguro y no lo publiques en Git.
 
Inicia el servidor:
 
```bash
php artisan serve
```
 
La API queda en `http://127.0.0.1:8000`.
 
---
 
## 4. Configuración de Passport
 
| Elemento | Dónde |
|---|---|
| Instalación | `php artisan install:api --passport` |
| Trait y contrato en el modelo de usuario | `app/Models/User.php` (`HasApiTokens`, `OAuthenticatable`) |
| Guard `api` con driver `passport` | `config/auth.php` |
| Definición de scopes y vigencia del token | `app/Providers/AppServiceProvider.php` |
| Middleware de protección | `Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner` |
| Rutas de la API | `routes/api.php` |
| Lógica de identidad y revocación | `app/Http/Controllers/AuthController.php` |
| Lógica académica | `EstudianteController`, `MateriaController`, `MatriculaController` |
 
La lógica de autenticación (`AuthController`) está separada de la lógica de gestión académica, como pide el taller.
 
### Scopes definidos
 
| Scope | Permite |
|---|---|
| `estudiantes:read` | Listar y consultar estudiantes |
| `estudiantes:write` | Registrar estudiantes |
| `materias:read` | Listar materias |
| `matriculas:read` | Listar matrículas |
 
---
 
## 5. Obtener un token
 
```
POST /oauth/token
Content-Type: application/x-www-form-urlencoded
Accept: application/json
 
grant_type=client_credentials
client_id=<CLIENT_ID>
client_secret=<CLIENT_SECRET>
scope=estudiantes:read
```
 
Respuesta:
 
```json
{
  "token_type": "Bearer",
  "expires_in": 3600,
  "access_token": "eyJ0eXAiOiJKV1Qi..."
}
```
 
Para solicitar varios scopes se separan con espacio:
`scope=estudiantes:read materias:read`.
 
El token se envía en cada solicitud:
 
```
Authorization: Bearer <access_token>
```
 
---
 
## 6. Endpoints
 
| Método | Ruta | Scope requerido | Descripción |
|---|---|---|---|
| POST | `/oauth/token` | Público (requiere credenciales del cliente) | Emite el access token |
| GET | `/api/me` | Cualquier token válido | Identidad del cliente autenticado |
| POST | `/api/logout` | Cualquier token válido | Revoca el token actual |
| GET | `/api/estudiantes` | `estudiantes:read` | Listar estudiantes |
| GET | `/api/estudiantes/{id}` | `estudiantes:read` | Consultar un estudiante |
| POST | `/api/estudiantes` | `estudiantes:write` | Registrar un estudiante |
| GET | `/api/materias` | `materias:read` | Listar materias |
| GET | `/api/matriculas` | `matriculas:read` | Listar matrículas |
 
### Sobre `/api/me`
 
Con Client Credentials el token pertenece a una **aplicación**, no a una persona, por lo que `/api/me` devuelve los datos del cliente OAuth (tipo, id, nombre, scopes y fecha de expiración) y no los de un usuario de la tabla `users`.
 
### Códigos de estado
 
| Código | Cuándo ocurre |
|---|---|
| 200 | Solicitud procesada correctamente |
| 201 | Estudiante creado |
| 401 | Token ausente, inválido, expirado o revocado; o credenciales de cliente incorrectas en `/oauth/token` |
| 403 | Token válido, pero sin el scope que exige la ruta |
| 404 | Recurso inexistente |
| 422 | Error de validación de datos |
 
---
 
## 7. Ciclo de vida del token
 
| Etapa | Descripción |
|---|---|
| **Emisión** | El cliente presenta `client_id` y `client_secret` en `/oauth/token`. Si son correctos, Passport firma un JWT y registra el token en `oauth_access_tokens`. |
| **Uso** | El cliente envía el token como `Bearer` en cada petición. El middleware verifica firma, vigencia, revocación y scopes. |
| **Expiración** | La vigencia se configura con `PASSPORT_TOKEN_TTL_SECONDS` (por defecto 3600 s). Pasado ese tiempo el token deja de ser aceptado y responde 401. |
| **Renovación** | Client Credentials **no entrega refresh token**. Cuando el token expira, el cliente simplemente solicita uno nuevo con sus credenciales. |
| **Revocación** | `POST /api/logout` marca el token como revocado en la base de datos (`oauth_access_tokens.revoked = true`). Desde ese momento responde 401 aunque su fecha de expiración no haya llegado. |
 
Nota: las columnas `expires_at` de las tablas de Passport son informativas. La expiración real viaja firmada dentro del JWT, por lo que si se necesita invalidar un token antes de tiempo se debe **revocar**.
 
---
 
## 8. Pruebas
 
La colección de Bruno está en `../Bruno/Passport` y se exportó a `../Bruno/Passport.postman_collection.json`. Las capturas están en `../Comparacion/Evidencias/passport/`.
 
### Configuración de Bruno
 
Crear un environment `local` con:
 
| Variable | Valor |
|---|---|
| `baseUrl` | `http://127.0.0.1:8000` |
| `client_id` | Client ID del cliente creado |
| `client_secret` | Client Secret (como variable **Secret**, nunca en texto plano) |
 
Las variables `token`, `token_full`, `token_materias`, `token_revocar` y `token_corto` las rellenan automáticamente los scripts *Post Response* de cada solicitud de token.
 
### Casos probados
 
| Carpeta | Solicitud | Resultado esperado |
|---|---|---|
| 1-Autenticacion | Obtener token (estudiantes:read) | 200 |
| 1-Autenticacion | Obtener token (todos los scopes) | 200 |
| 2-Acceso correcto | Listar estudiantes | 200 |
| 2-Acceso correcto | Ver estudiante | 200 |
| 2-Acceso correcto | Consultar identidad (me) | 200 |
| 2-Acceso correcto | Listar matrículas | 200 |
| 3-Casos de error | Sin token | 401 |
| 3-Casos de error | Token inválido | 401 |
| 3-Casos de error | Credenciales de cliente incorrectas | 401 |
| 3-Casos de error | Scope insuficiente | 403 |
| 3-Casos de error | Me sin token | 401 |
| 3-Casos de error | Estudiante inexistente | 404 |
| 4-Scope correcto | Obtener token (materias:read) | 200 |
| 4-Scope correcto | Listar materias | 200 |
| 5-Escritura | Crear estudiante | 201 |
| 5-Escritura | Crear estudiante con datos inválidos | 422 |
| 5-Escritura | Crear estudiante sin scope de escritura | 403 |
| 6-Revocacion y expiracion | Obtener token para revocar | 200 |
| 6-Revocacion y expiracion | Usar token antes de revocar | 200 |
| 6-Revocacion y expiracion | Revocar token (logout) | 200 |
| 6-Revocacion y expiracion | Usar token después de revocar | 401 |
| 6-Revocacion y expiracion | Obtener token de vida corta | 200 (`expires_in` = 15) |
| 6-Revocacion y expiracion | Usar token expirado | 401 |
 
### Prueba de scope insuficiente
 
Un token emitido solo con `estudiantes:read` puede consultar `/api/estudiantes`, pero al llamar a `/api/materias` responde **403**, porque esa ruta exige `materias:read`. Con un token que incluya `materias:read` la misma ruta responde 200.
 
### Prueba de expiración
 
Para no esperar una hora, se cambia temporalmente `PASSPORT_TOKEN_TTL_SECONDS=15` en `.env`, se reinicia el servidor, se obtiene un token, se espera unos 20 segundos y se consulta la API: responde 401. Después se restaura el valor a `3600`.
 
---
 
## 9. Consideraciones de seguridad
 
- **HTTPS obligatorio fuera de desarrollo.** El `client_secret` y el token viajan en cada solicitud. Sin HTTPS pueden ser interceptados.
- El **`client_secret` no se sube a Git**, no se coloca en este README ni en la colección de Bruno. En Bruno se guarda como variable *Secret*.
- Las llaves de Passport (`storage/oauth-*.key`) y el archivo `.env` están excluidos del repositorio.
- Si un secreto se expone, se crea un cliente nuevo con `php artisan passport:client --client` y se elimina el anterior.
- Los tokens tienen vigencia corta (1 hora) para limitar el daño si alguno se filtra.
- Cada ruta exige solo el scope mínimo necesario (principio de menor privilegio).
- Las respuestas de error no exponen detalles internos: `APP_DEBUG` debe estar en `false` fuera del entorno de desarrollo.
## 10. Limitaciones de este enfoque
 
- Client Credentials identifica a una **aplicación**, no a una persona. No sirve para saber qué usuario humano hizo una acción.
- No existe refresh token: cada renovación exige volver a presentar el `client_secret`.
- Passport requiere base de datos y llaves de firma, lo que lo hace más pesado que una API Key o HTTP Basic.
- La revocación consulta la base de datos en cada petición, por lo que esta solución **no es completamente stateless**.
 
