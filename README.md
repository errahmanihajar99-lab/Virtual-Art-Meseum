# Virtual Art Museum

Virtual Art Museum es un sitio web donde comparto mis obras de arte. Los usuarios pueden crear una cuenta, iniciar sesión y explorar la galería.

## Funcionalidades

- Registro e inicio de sesión.
- Galería con quatro obras por página.
- Envío de un correo de bienvenida con PHPMailer.
- Diseño adaptable y navegación con teclado.

## Tecnologías

HTML, CSS, JavaScript, PHP, MySQL, PDO y PHPMailer.

## Cómo ejecutar el proyecto

1. Copia la carpeta del proyecto dentro de `C:\xampp\htdocs`.
2. Inicia Apache y MySQL desde XAMPP.
3. En phpMyAdmin, crea la base de datos `prjf01_hajar_errahmani` e importa el archivo `prjf01_hajar_errahmani.sql`.
4. Comprueba los datos de conexión en `PDO/connexio.php`. En mi entorno, MySQL usa el puerto `3307`.
5. Si Apache usa el puerto `8080` y la carpeta se llama `Hajar_Errahmani_PrjF1-`, abre [el museo en localhost](http://localhost:8080/Hajar_Errahmani_PrjF1-/contingut/index.php). Ajusta el puerto y la ruta si tu instalación es diferente.

Para activar el correo de bienvenida, configura SMTP en `PDO/configuracio_PHPMailer.php` y guarda los datos de acceso fuera del repositorio.
