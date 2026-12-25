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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Espace Membre</title>
    <link rel="stylesheet" href="assets/css/auth.css">
</head>

<body>

    <main class="card">

        <div class="brand">
            <svg viewBox="0 0 24 24">
                <path d="M12 9C9 7 6 7 3 8v12c3-1 6-1 9 1 3-2 6-2 9-1V8c-3-1-6-1-9 1v12M12 9V5M12 5 8 3M12 5l4-2" />
                <circle cx="7" cy="3" r="1" />
                <circle cx="17" cy="3" r="1" />
            </svg>
            BiblioTech
        </div>

        <div class="content">
            <h1>Bienvenue, <?= htmlspecialchars($username) ?> !</h1>
            <p>Vous êtes connecté avec succès à l'application PHP + PDO + MySQL.</p>

            <div class="buttons">
                <a href="dashboard.php" class="btn">Page d'Accueil</a>
                <a href="logout.php" class="btn btn-logout">Se déconnecter</a>
            </div>
        </div>

    </main>

</body>

</html>