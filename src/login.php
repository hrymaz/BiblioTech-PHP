<?php

require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $db->prepare("SELECT * FROM users WHERE email = :email");

    $stmt->execute([
        'email' => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && $password == $user['password']) {

        echo 'Bienvenue, vous êtes connecté(e) avec succès !';

    } else {

        echo "Cet e-mail ou ce mot de passe est incorrect";

    }
}
?>