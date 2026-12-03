<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $errors = [];

    // 1. Récupérer les champs du formulaire.
    $username = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $motDePasse = trim($_POST["password"] ?? "");

    // 2. Valider les données.
    if ($username === '' || $email === '' || $motDePasse === ''){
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
    } else{

        $pseudo = $username;
        
        require_once __DIR__ . '/connexio.php';

        $requete = $connexio->prepare(
            'SELECT id, username, mot_de_passe_hash
             FROM `user`
             WHERE username = :username AND email = :email'
        );       
        
        $requete->execute([
            'username' => $pseudo,
            'email' => $email
        ]);

        $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

        if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe_hash'])) {
            session_regenerate_id(true);
            unset($_SESSION['login_old'], $_SESSION['login_error']);

            $_SESSION['user_id'] = $utilisateur['id'];
            $_SESSION['username'] = $utilisateur['username'];

            header('Location: ../contingut/Navegador.php', true, 303);
            exit;
        }

        $_SESSION['login_old'] = [
            'name' => $pseudo,
            'email' => $email,
        ];
        $_SESSION['login_error'] = 'Pseudo, e-mail ou mot de passe incorrect.';

        header('Location: ../contingut/Login.php', true, 303);
        exit;
    }    
}