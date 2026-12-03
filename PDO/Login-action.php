<?php
session_start();

$useername = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    // 1. Récupérer les champs du formulaire.
    $username = trim($_GET["name"] ?? "");
    $email = trim($_GET["email"] ?? "");

    // 2. Valider les données.
    if ($username === '' || $email === ''){
        $errors[] = "completer les champs";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "Unvalid email";
    }

    if (!empty($errors)) {
        $_SESSION['login_old'] = [
            'name' => $username,
            'email' => $email,
        ];
        $_SESSION['login_error'] = implode(' ', $errors);

        header('Location: ../contingut/Login.php', true, 303);
        exit;
    }
}