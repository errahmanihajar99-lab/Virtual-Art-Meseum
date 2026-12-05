# Memoria de Virtual Art Museum

**Autora:** Hajar Errahmani

## Presentación

Virtual Art Museum es un sitio web donde expongo mis propias obras de arte. Para acceder a la galería, los visitantes pueden registrarse e iniciar sesión.

## Arquitectura y base de datos

La interfaz está hecha con HTML, CSS y JavaScript. El servidor utiliza PHP y se conecta a MySQL mediante PDO.

| Tabla | Contenido |
|---|---|
| `user` | Datos de la cuenta, correo electrónico, nombre de usuario y hash de la contraseña. |
| `oeuvre` | Título, descripción y ruta de la imagen de cada obra. |

## Desarrollo

1. Creé las páginas de inicio, registro, inicio de sesión y galería.
2. Creé la base de datos y configuré la conexión con PDO en `PDO/connexio.php`.
3. Usé `POST` para enviar y validar los formularios. Al registrar una cuenta, PHP genera el nombre de usuario y guarda el hash de la contraseña.
4. En el inicio de sesión, PHP verifica la contraseña con `password_verify()` y guarda el identificador del usuario en la sesión para controlar el acceso a la galería.
5. Configuré PHPMailer para intentar enviar un correo de bienvenida después de crear la cuenta.
6. En la galería, usé `GET` para leer el número de página y `LIMIT` y `OFFSET` para mostrar tres obras por página.

## Pruebas y resultados

Comprobé la creación de cuentas en phpMyAdmin y el rechazo de un registro duplicado. Con las siete obras cargadas, el resultado esperado de la paginación es de tres obras en la primera página, tres en la segunda y una en la tercera. Queda por confirmar la recepción del correo de bienvenida.
