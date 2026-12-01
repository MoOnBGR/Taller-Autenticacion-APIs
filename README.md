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
