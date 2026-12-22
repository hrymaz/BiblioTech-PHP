<?php

session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Espace Membre</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="home">

    <div class="bg-white p-8 rounded-lg shadow-md text-center w-96">

        <h1 class="text-2xl font-bold text-green-600 mb-3">
            Bienvenue, <?= htmlspecialchars($username) ?> !
        </h1>

        <p class="text-gray-600 mb-6">
            Vous êtes connecté avec succès à l'application PHP + PDO + MySQL.
        </p>

        <a href="logout.php">
            Se déconnecter
        </a>

    </div>

</body>
</html>