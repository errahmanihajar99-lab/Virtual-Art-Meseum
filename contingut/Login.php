<?php
session_start();

$old = $_SESSION['login_old'] ?? [];
$erreur = $_SESSION['login_error'] ?? '';

unset($_SESSION['login_old'], $_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Virtual Art Meseum is a website that allows you to explore and discover art from around the world.">

    <title>Virtual Art Museum | Login</title>

    <link rel="icon" type="image/png" href="../image/favicon/favicon.webp">

    
    <link rel="stylesheet" href="../style/general.css">
    <link rel="stylesheet" href="../style/Login.css">
</head>

<body>
    <!-- Contenido principal de la página de inicio de sesión -->
    <main class="login">
        <h1>Welcome back!</h1>

        <!-- Formulario de inicio de sesión -->
        <form class="login_form" method="post" action="../PDO/Login-action.php" >

                <!-- Campos obligatorios: nombre, correo electrónico y contraseña -->
            <div class="fields">
                    <div class="field">
                    <label for="username">user name</label>
                    <input type="text" id="username" name="name" class="name" placeholder="username" autocomplete="username" value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="field">
                    <label for="email">email</label>
                    <input type="email" id="email" name="email" class="email" placeholder="E-mail" autocomplete="email" value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="field">
                    <label for="password">password</label>
                    <input type="password" id="password" name="password" class="password" placeholder="password" autocomplete="new-password" value="<?= htmlspecialchars($old['password'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
             </div>
            
            
            

            <div class="login_button">
                <!-- Enlace para recuperar la contraseña -->
                <a href="" class="forgot"> I forgot the password</a>

                <!-- Botón de inicio de sesión -->
                <button type="submit">Login</button>
            </div>
        </form>
        <?php if ($erreur !== ''): ?>
            <p class="login_error" role="alert">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
    </main>

    <footer class="footer">
        <a class="brand" href="./Home.html">Virtual Art Museum.</a>
        <p>Where art comes to life.</p>
    </footer>
    
    <script src="../script/script.js"></script>
</body>
</html>