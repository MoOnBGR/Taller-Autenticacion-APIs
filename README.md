# Taller de Autenticación de APIs REST - ITI-621
 
Este repositorio contiene el desarrollo del taller práctico para la unidad V (Seguridad y control en los servicios web) de la carrera de Tecnologías y Sistemas Web III. El proyecto consiste en la implementación de cinco mecanismos diferentes de autenticación para APIs REST, desarrollados de forma independiente en Laravel 12, utilizando PostgreSQL como motor de base de datos y Bruno como cliente para las pruebas de los endpoints.
 
## Integrantes y Distribución de Proyectos
 
| Integrante | Proyecto Asignado | Mecanismo de Autenticación | Responsabilidad Transversal |
| :--- | :--- | :--- | :--- |
| Mariangel Artavia | Proyecto 01 - Sanctum | Tokens Personales | Modelo de datos compartido y seeders |
| Barbara Garay | Proyecto 02 - JWT | JSON Web Token | Plantilla Bruno (variables de entorno) |
| Fabricio Venegas | Proyecto 03 - Passport | OAuth 2.0 | Tabla comparativa de mecanismos |
| Irvin Arce | Proyecto 04 - API Key | API Key (Middleware) | Respuestas a las 12 preguntas de análisis |
| Naraly Trigueros | Proyecto 05 - Basic Auth | HTTP Basic | README general, conclusión y revisión final |
 
## Estructura del Repositorio
 
- `Proyecto-01-Sanctum/` a `Proyecto-05-Basic-Auth/`: Código fuente independiente de cada aplicación Laravel.
- `Bruno/`: Colecciones de Bruno (archivos .bru) organizadas por proyecto y sus respectivas exportaciones a formato Postman (.json).
- `Comparacion/`: Documentación grupal que incluye la tabla comparativa, las respuestas a las preguntas de análisis y la carpeta `Evidencias/` con las capturas de pantalla de las pruebas realizadas.
## Requisitos Previos del Entorno
 
Para ejecutar cualquiera de los proyectos, el equipo de desarrollo debe contar con el siguiente entorno configurado:
 
1. PHP 8.2 o superior.
2. Composer instalado y actualizado.
3. PostgreSQL 14 o superior, corriendo en el puerto 5432.
4. Cliente de APIs Bruno (o Postman) para realizar las peticiones.
5. Extensiones de PHP habilitadas: pdo_pgsql, pgsql, openssl, mbstring, curl y fileinfo.
## Instrucciones Generales de Instalación y Ejecución
 
Cada uno de los cinco proyectos es una aplicación Laravel autónoma. Para ejecutar un proyecto en la máquina local, se deben seguir los siguientes pasos:
 
1. Clonar el repositorio completo en la máquina local:
   `git clone https://github.com/MoOnBGR/Taller-Autenticacion-APIs.git`
2. Ingresar a la carpeta del proyecto que se desea ejecutar. Por ejemplo, para el proyecto de Basic Auth:
   `cd Proyecto-05-Basic-Auth`
3. Instalar todas las dependencias de PHP definidas en el proyecto mediante Composer:
   `composer install`
4. Crear el archivo de configuración de entorno copiando el archivo de ejemplo:
   `cp .env.example .env`
5. Abrir el archivo `.env` y configurar las variables de conexión a la base de datos PostgreSQL, asegurándose de crear previamente una base de datos vacía para el proyecto:
   `DB_CONNECTION=pgsql`
   `DB_HOST=127.0.0.1`
   `DB_PORT=5432`
   `DB_DATABASE=nombre_de_la_base`
   `DB_USERNAME=tu_usuario`
   `DB_PASSWORD=tu_contraseña`
6. Generar una nueva clave de seguridad para la aplicación Laravel:
   `php artisan key:generate`
7. Ejecutar las migraciones para crear las tablas en la base de datos y cargar los datos de prueba (seeders):
   `php artisan migrate:fresh --seed`
8. Iniciar el servidor de desarrollo local de Laravel:
   `php artisan serve`
El servidor quedará corriendo en `http://127.0.0.1:8000` y estará listo para recibir peticiones a través de los endpoints definidos en cada proyecto.
 
## Enlaces a Documentación Individual
 
Cada proyecto cuenta con su propio archivo README con las instrucciones específicas y detalles de los endpoints:
 
- [Proyecto 01 - Sanctum](./Proyecto-01-Sanctum/README.md)
- [Proyecto 02 - JWT](./Proyecto-02-JWT/README.md)
- [Proyecto 03 - Passport](./Proyecto-03-Passport/README.md)
- [Proyecto 04 - API Key](./Proyecto-04-API-Key/README.md)
- [Proyecto 05 - Basic Auth](./Proyecto-05-Basic-Auth/README.md)
## Conclusión General
 
El desarrollo de este taller permitió comparar de manera práctica cinco mecanismos distintos de autenticación, evidenciando que la elección de uno u otro depende directamente de las necesidades del sistema, la arquitectura y el nivel de seguridad requerido.
 
HTTP Basic resulta ser el método más sencillo de implementar, pero representa un riesgo si no se utiliza bajo una conexión cifrada HTTPS, ya que las credenciales viajan en texto plano codificado en Base64. Por su parte, las API Keys ofrecen una solución rápida y eficiente para autenticación entre servidores (Machine-to-Machine), aunque carecen de un contexto de usuario.
 
En el ecosistema moderno de Laravel, Sanctum se posiciona como la opción más equilibrada para SPAs y aplicaciones móviles por su simplicidad y manejo de tokens. JWT destaca por su naturaleza stateless, siendo ideal para arquitecturas distribuidas y microservicios. Finalmente, Passport implementa el estándar OAuth 2.0, siendo la opción más robusta y compleja, necesaria cuando se requiere delegar el acceso a recursos por parte de aplicaciones de terceros.
 
En conclusión, no existe un mecanismo universalmente superior; la seguridad y eficiencia del sistema dependen de la correcta aplicación del método adecuado al contexto del negocio.
 
## Tabla Comparativa de los Mecanismos de Autenticación
 
La tabla se completó con base en las implementaciones realizadas en cada proyecto, no solo con definiciones teóricas.
 
| Criterio | Sanctum | JWT | Passport | API Key | Basic Auth |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **¿Qué identidad verifica?** | A un usuario registrado en la tabla `users`, autenticado con correo y contraseña. | Al usuario que inició sesión; la identidad viaja dentro del token (claim `sub`). | A una aplicación cliente OAuth (por ejemplo "Sistema de Biblioteca") registrada en `oauth_clients`. En Client Credentials no hay una persona involucrada. | A una aplicación o consumidor registrado en la tabla `api_clients`, no a una persona. | A un usuario de la tabla `users`, verificado con usuario y contraseña. |
| **¿Cómo se presenta la credencial?** | Header `Authorization: Bearer <token>`. El token tiene formato `<id>\|<hash_aleatorio>` generado por Sanctum. | Header `Authorization: Bearer <token>`. Token firmado (HS256). Usuario y contraseña se envían una sola vez, en el login. | Header `Authorization: Bearer <access_token>` (JWT firmado). Se obtiene antes en `POST /oauth/token` con `client_id`, `client_secret` y `scope`. | Header `X-API-Key` con la clave de la aplicación. | Header `Authorization: Basic <usuario:contraseña en Base64>`, enviado en cada petición. |
| **¿Dónde se valida?** | Middleware `auth:sanctum`, que consulta la tabla `personal_access_tokens` y compara el hash del token. | Guard `api` con driver `jwt`. La firma se valida sin consultar la base de datos; solo se consulta en caché la lista negra de tokens invalidados. | Middleware `EnsureClientIsResourceOwner` de Passport: verifica firma, expiración, revocación (`oauth_access_tokens`) y scopes requeridos por la ruta. | Middleware propio `ValidateApiKey`, que calcula el hash SHA-256 de la clave recibida y lo compara con `api_clients`. | Middleware que lee el header `Authorization`, decodifica Base64 y verifica el usuario y el hash de la contraseña contra `users`. |
| **¿Cómo se controla la expiración?** | Por defecto los tokens no expiran. Se puede configurar `expiration` (en minutos) en `config/sanctum.php`. En este proyecto se dejó sin expiración para que la revocación sea manual vía logout. | Sí expira: 60 minutos (`JWT_TTL`), renovable con `/refresh` dentro de una ventana de 14 días (`JWT_REFRESH_TTL`). | Vigencia de 1 hora, configurable con `PASSPORT_TOKEN_TTL_SECONDS`. Client Credentials no entrega refresh token: al expirar, el cliente solicita uno nuevo. | La clave no expira por sí sola; es válida mientras la aplicación esté activa. | No expira por sí solo; la "sesión" dura lo que dura la petición. |
| **¿Cómo se revoca o desactiva?** | `POST /api/logout` ejecuta `currentAccessToken()->delete()`. También se pueden revocar todos con `$user->tokens()->delete()`. | Mediante lista negra: al hacer logout o refresh el token queda invalidado aunque no haya expirado (probado: devuelve 401). | `POST /api/logout` marca el token como revocado en `oauth_access_tokens`; desde ese momento responde 401. | Se desactiva el cliente (estado inactivo) con el mecanismo administrativo; la clave deja de funcionar y responde 401. | No se puede revocar una credencial individual; para quitar el acceso hay que cambiar la contraseña del usuario. |
| **¿Requiere almacenamiento de credenciales?** | Sí. `users` (contraseña con bcrypt) y `personal_access_tokens` (hash SHA-256 del token). | El servidor no guarda sesiones (stateless). Solo guarda en caché la lista negra de tokens invalidados. | Sí. `oauth_clients`, `oauth_access_tokens` y las llaves de firma `oauth-private.key` / `oauth-public.key`. | Sí. Tabla `api_clients` con la clave almacenada como hash SHA-256 (nunca en texto plano). | No hay tokens en el servidor; solo `users` con la contraseña hasheada. |
| **¿Qué tipo de consumidor lo utiliza?** | Aplicaciones móviles propias y SPA del mismo dominio, donde el usuario final se autentica con sus credenciales. | Aplicaciones móviles, SPA y comunicación entre servicios. | Sistemas externos o de terceros que consumen la API (servidor a servidor). | Sistemas externos o aplicaciones integradoras (máquina a máquina). | Scripts, pruebas internas y sistemas muy básicos. |
| **Ventajas** | Instalación muy simple (`php artisan install:api`). Un usuario puede tener varios tokens (uno por dispositivo). Permite revocar un token específico. Integración nativa con Eloquent. | Stateless y escalable: la firma se valida sin consultar la base de datos. Refresh evita pedir la contraseña otra vez. Sirve entre servicios. | Estándar OAuth 2.0. Scopes que limitan los permisos por ruta. Permite delegar acceso a aplicaciones de terceros. Revocación y expiración controladas. | Muy simple y rápido de implementar. Cada aplicación tiene su propia clave, que se puede desactivar de forma individual. Permite rate limiting por consumidor. | El más simple de implementar. No requiere endpoint de login ni manejo de tokens. |
| **Limitaciones** | Requiere almacenamiento en base de datos (no es stateless) y consulta la BD en cada petición. No está diseñado para terceros ni flujos OAuth. No maneja scopes avanzados. | Un JWT no se puede revocar solo con la firma: se necesita lista negra, y con varios servidores esa lista requiere caché compartida (por ejemplo Redis). El contenido es legible (Base64), solo está firmado, no cifrado. | Es el más complejo y pesado: requiere paquete, migraciones, llaves y gestión de clientes. Con Client Credentials no hay contexto de usuario ni refresh token. | Identifica a una aplicación, no a una persona. No tiene contexto de usuario. Si la clave se filtra, cualquiera puede usarla hasta que se desactive. | Las credenciales viajan en cada petición. No se puede revocar individualmente. El servidor valida la contraseña en cada petición. Sin HTTPS es altamente vulnerable. |
| **Escenario recomendado** | Apps móviles propias y SPA del mismo dominio, sin terceros consumiendo la API. | APIs REST propias, apps móviles, SPA y arquitecturas distribuidas o microservicios. | Cuando se debe delegar acceso a aplicaciones de terceros con permisos acotados (scopes), como integrar un sistema externo. | Integración entre sistemas (máquina a máquina) donde basta identificar a la aplicación consumidora. | Pruebas internas, scripts o sistemas muy básicos, siempre sobre HTTPS. |
 
### Criterios complementarios
 
| Criterio | Sanctum | JWT | Passport | API Key | Basic Auth |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Complejidad de implementación** | Baja | Media (paquete, clave secreta, guard propio, refresh y lista negra) | Alta | Baja a media (migración, comando y middleware propio) | Baja (el más simple de todos) |
| **HTTPS** | Obligatorio | Obligatorio: el contenido del token es legible y la clave `JWT_SECRET` debe protegerse | Obligatorio: viajan el `client_secret` y el token | Obligatorio: la clave viaja en cada petición | Obligatorio: Base64 no es cifrado |
| **Escalabilidad** | Media: consulta la base de datos en cada petición | Alta: no hay sesión en el servidor | Media: consulta la base de datos para validar revocación | Media: consulta la base de datos en cada petición | Baja para sistemas grandes: valida la contraseña en cada petición |
| **Experiencia de usuario** | Buena: el usuario inicia sesión una vez y el cliente reutiliza el token | Buena: inicia sesión una vez y el refresh evita pedir la contraseña otra vez | No aplica: el consumidor es una aplicación, no una persona | No aplica: el consumidor es una aplicación | Básica: el navegador muestra una ventana emergente nativa de usuario y contraseña |
 
