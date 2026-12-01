# Preguntas de análisis — Taller de autenticación de APIs REST (Laravel 13)

**Curso:** Tecnologías y Sistemas Web III (ITI-621)
**Responsable de este documento:** Integrante 4 (Proyecto 04 — API Key)

> Los ejemplos salen de los cinco proyectos del taller: Sanctum (P1), JWT (P2),
> Passport (P3), API Key (P4) y HTTP Basic (P5).

---

## 1. ¿Cuál es la diferencia entre autenticación y autorización?

**Autenticación** responde *¿quién eres?*: verifica la identidad de quien hace la solicitud
(un usuario o una aplicación). **Autorización** responde *¿qué puedes hacer?*: decide si esa
identidad ya verificada tiene permiso para la operación pedida.

Se reflejan en los códigos HTTP: si la credencial falta o es inválida, la respuesta es
**401 Unauthorized** (falla la autenticación); si la credencial es válida pero no alcanza,
la respuesta es **403 Forbidden** (falla la autorización).

*Ejemplos del taller:* en el Proyecto 4, el middleware `ValidateApiKey` autentica a la
aplicación (¿esta clave existe y está activa?). En el Proyecto 3, el scope
`estudiantes:read` autoriza: un token válido sin ese scope es autenticado, pero recibe 403.

---

## 2. ¿Por qué una API Key no necesariamente permite identificar a la persona que utiliza una aplicación?

Porque la API Key se entrega a una **aplicación**, no a una persona. Todas las personas,
desarrolladores o servidores que usen esa aplicación envían la misma clave, así que la API
solo sabe *qué aplicación* consulta, no *quién* está detrás. Además, una clave se puede
copiar, compartir o filtrar, y quien la tenga la usa igual.

*Ejemplo:* en la tabla `api_clients` del Proyecto 4 solo se guarda el nombre de la aplicación
y el hash de su clave; no hay ningún dato de una persona. El endpoint `/me` devuelve el
nombre de la aplicación consumidora, no un usuario. Por eso una API Key no debe confundirse
con una contraseña de usuario.

---

## 3. ¿Qué diferencia existe entre un token personal de Sanctum y un JWT?

| | Token personal de Sanctum | JWT |
|---|---|---|
| Qué es | Cadena aleatoria sin significado (token opaco) | Token firmado que contiene datos (claims) como `sub` y `exp` |
| Dónde se valida | Consultando la base de datos (`personal_access_tokens`) | Verificando la firma con la clave secreta, sin consultar la base de datos |
| Estado | El servidor guarda el token (hash) | El servidor no guarda nada (*stateless*) |
| Expiración | Opcional, se controla desde el servidor | Obligatoria dentro del propio token (`exp`, `JWT_TTL`) |
| Revocación | Inmediata: se borra el registro (`currentAccessToken()->delete()`) | Difícil: requiere una lista negra (*blacklist*) |

En resumen: Sanctum depende de la base de datos para validar y por eso es fácil de revocar;
JWT lleva la información dentro del token y por eso es más portable, pero más difícil de
invalidar.

---

## 4. ¿Por qué JWT no garantiza por sí solo que un token pueda revocarse inmediatamente?

Porque un JWT se valida solo con su firma y su fecha de expiración (`exp`), sin preguntarle
nada al servidor. Mientras la firma sea correcta y no haya vencido, el token se acepta, aunque
el usuario haya hecho logout o se le haya quitado el acceso.

Para revocarlo antes de tiempo hay que guardar los tokens invalidados en una **lista negra**
(`JWT_BLACKLIST_ENABLED=true`) y consultarla en cada solicitud. Eso devuelve la revocación,
pero se pierde parte de la ventaja *stateless*.

*Ejemplo:* en el Proyecto 2, un token con `JWT_TTL=60` sigue siendo válido hasta 60 minutos
si no hay blacklist. Una práctica común es usar tokens de vida corta.

---

## 5. ¿Qué aporta OAuth 2.0 que no ofrece una autenticación sencilla mediante API Key?

Una API Key es una clave fija, de larga duración, que da el mismo acceso siempre. OAuth 2.0
es un protocolo completo que aporta:

- **Un servidor de autorización** que emite tokens (en el taller, Passport).
- **Tokens de corta duración**, con expiración, renovación (*refresh*) y revocación.
- **Scopes**: permisos limitados por token (`estudiantes:read`).
- **Flujos según el caso**: *Client Credentials* para sistemas entre sí; *Authorization Code + PKCE* para usuarios.
- **Delegación**: una aplicación accede a datos de otro sistema sin recibir las credenciales del dueño.
- **Roles claros**: propietario del recurso, cliente, servidor de autorización y servidor de recursos.

*Ejemplo:* en el Proyecto 3 el Sistema de Biblioteca pide un token con `client_id` y
`client_secret` y solo puede leer estudiantes; en el Proyecto 4 la clave da el mismo acceso
indefinidamente hasta que se desactiva.

---

## 6. ¿Qué función cumplen los scopes en OAuth 2.0?

Los scopes **limitan lo que un token puede hacer**. Aplican el principio de mínimo privilegio:
cada cliente recibe solo los permisos que necesita. Son autorización, no autenticación.

*Ejemplo:* en el Proyecto 3 se define `estudiantes:read` ("Leer estudiantes") con
`Passport::tokensCan(...)` y la ruta se protege con `scope:estudiantes:read`. Un token con ese
scope consulta `/estudiantes` (200); un token válido sin ese scope recibe **403**; sin token, **401**.

---

## 7. ¿Por qué HTTP Basic requiere HTTPS?

Porque HTTP Basic envía `usuario:contraseña` en el encabezado `Authorization`, codificado en
**Base64**, y Base64 **no es cifrado**: cualquiera lo decodifica al instante. Además, las
credenciales viajan en **cada solicitud**, no se intercambian por un token.

Sin HTTPS, cualquiera que intercepte el tráfico (por ejemplo, en una red Wi-Fi pública) puede
leer el encabezado y recuperar usuario y contraseña. Con HTTPS toda la comunicación va cifrada.

*Ejemplo:* en el Proyecto 5, `Authorization: Basic dXN1YXJpb0BtYWlsLmNvbTpjbGF2ZQ==` se
decodifica directamente a `usuario@mail.com:clave`. Por eso tampoco se deben poner credenciales
en la URL ni registrar ese encabezado en los logs.

---

## 8. ¿Cuál mecanismo seleccionaría para una aplicación móvil que consume una API propia? Justifique.

**Laravel Sanctum (tokens personales).** La app y la API son del mismo equipo, así que no se
necesita la complejidad de OAuth. Razones:

- El usuario inicia sesión con correo y contraseña y recibe un token propio.
- Cada dispositivo tiene su token (`createToken('nombre-dispositivo')`) y el logout revoca solo ese.
- La revocación es inmediata (se borra el registro en la base de datos).
- El token se guarda en el almacenamiento seguro del dispositivo (Keychain / Keystore).

No usaría **API Key**, porque quedaría incrustada en la app y se puede extraer, y además no
identifica a la persona. Tampoco **HTTP Basic**, porque guardaría la contraseña en el teléfono
y la enviaría en cada petición. JWT sería una alternativa válida, pero con más trabajo para
revocar.

---

## 9. ¿Cuál mecanismo seleccionaría para integrar dos sistemas institucionales? Justifique.

**OAuth 2.0 con Client Credentials y scopes (Passport).** Es una integración entre sistemas
(máquina a máquina), sin una persona de por medio. Razones:

- Cada sistema tiene su `client_id` y `client_secret`.
- Recibe tokens de corta duración que se pueden revocar.
- Los scopes limitan qué datos puede leer cada sistema.
- Deja trazabilidad de qué cliente accedió a qué.

Si la integración es simple, de solo lectura y de bajo riesgo (como el sistema externo que
consulta `/materias` en el Proyecto 4), una **API Key por sistema** también es aceptable, siempre
con HTTPS, hash de la clave en base de datos, posibilidad de desactivarla, rotación periódica
y rate limiting.

---

## 10. ¿Es recomendable habilitar los cinco mecanismos para todas las rutas de una misma API? Explique los riesgos y criterios de diseño.

**No.** Los motivos:

- **Mayor superficie de ataque:** la seguridad de la API pasa a ser la del mecanismo más débil. Si Basic o una API Key abren una ruta sensible, de poco sirve que Passport proteja las demás.
- **Complejidad:** varios guards y middleware juntos son difíciles de configurar, probar y auditar; el orden de los middleware puede producir comportamientos inesperados.
- **Inconsistencia:** cada mecanismo expira, se revoca y responde distinto, lo que confunde a los consumidores y complica los logs.
- **Mantenimiento:** más código y más configuración que revisar ante cada vulnerabilidad.

*Criterios de diseño:* elegir según el tipo de consumidor (persona o aplicación), la
sensibilidad del recurso y la necesidad de expiración, revocación y scopes; usar uno o dos
mecanismos por grupo de rutas y aplicar mínimo privilegio. Por eso el taller mantiene los
cinco proyectos separados.

---

## 11. ¿Qué controles adicionales implementaría para proteger una API expuesta públicamente?

- **HTTPS obligatorio** (con HSTS) en todo el tráfico.
- **Rate limiting** por IP y por consumidor (en el Proyecto 4, `throttle` con respuesta 429).
- **Validación estricta de datos** de entrada y límites de tamaño de las solicitudes.
- **Expiración y rotación** de credenciales; **scopes** de mínimo privilegio.
- **Hash** de contraseñas y claves en base de datos; secretos solo en variables de entorno.
- **Logs sin credenciales** (sin `Authorization` ni `X-API-Key`), con monitoreo y alertas de intentos fallidos.
- **CORS restrictivo** y, si aplica, lista blanca de IP.
- **Errores genéricos**, sin detalles internos ni rastros de pila.
- **Firewall / WAF**, dependencias actualizadas y copias de respaldo.

---

## 12. ¿Qué relación existe entre autenticación, autorización y limitación de solicitudes (rate limiting)?

Son tres capas de control que se complementan y responden preguntas distintas:

- **Autenticación:** ¿quién eres? (401 si falla).
- **Autorización:** ¿qué puedes hacer? (403 si falla).
- **Rate limiting:** ¿cuántas veces y con qué frecuencia? (429 si se excede).

La autenticación permite limitar **por consumidor** (sin identidad solo se puede limitar por
IP). La autorización reduce lo que una identidad puede hacer, y el rate limiting reduce el daño
que puede causar aun con credenciales válidas (abuso, scraping) o al intentar adivinarlas
(fuerza bruta).

*Ejemplo:* en el Proyecto 4 hay tres comprobaciones en cadena: el límite por IP, la validación
de la API Key (401) y el límite de 60 solicitudes por minuto por clave (429).
