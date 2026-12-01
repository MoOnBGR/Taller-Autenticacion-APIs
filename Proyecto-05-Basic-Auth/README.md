# Proyecto 05 - HTTP Basic Auth

Este proyecto implementa autenticación HTTP Basic para una API REST en Laravel 12, utilizando PostgreSQL como base de datos.

## Instalación
1. Clonar el repositorio.
2. Copiar el archivo `.env.example` a `.env` y configurar las credenciales de PostgreSQL (`auth_basic`).
3. Ejecutar `composer install`.
4. Ejecutar `php artisan key:generate`.
5. Ejecutar `php artisan migrate:fresh --seed`.
6. Levantar el servidor con `php artisan serve`.

## Usuario de prueba
- **Email:** `basic@test.com`
- **Password:** `password123`

## Consideraciones de Seguridad
**¿Por qué Base64 no es cifrado?**
El estándar HTTP Basic Auth utiliza la codificación Base64 para transmitir el usuario y la contraseña en el encabezado `Authorization`. Es fundamental entender que **Base64 no es un algoritmo de cifrado ni de hashing**, sino una simple codificación de texto. Cualquier persona que intercepte la petición puede decodificar el Base64 en milisegundos y obtener las credenciales en texto plano.

**¿Por qué requiere HTTPS?**
Debido a que las credenciales viajan en texto plano (solo codificadas), si se utiliza HTTP sin cifrar, un atacante en la misma red podría interceptar el tráfico y robar la contraseña. Por lo tanto, **HTTP Basic Auth solo debe usarse bajo conexiones seguras HTTPS (TLS/SSL)**.

## Logging
Para evitar filtraciones de credenciales en los archivos de log, la aplicación está configurada para no registrar el encabezado `Authorization` en caso de errores.
