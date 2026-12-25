<?php

session_start();

if (isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . "/../config/database.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Veuillez remplir tous les champs.";
    } else {
        $sql = "SELECT id, name, email, password
                FROM users
                WHERE email = :email";
        $stmt = $db->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['name'];
            header('Location: index.php');
            exit;
        } else {
            $error = "Email ou mot de passe incorrect.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - BiblioTech</title>
    <link rel="stylesheet" href="assets/css/login.css">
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
            <h1>Connexion</h1>
            <p>Accédez à votre bibliothèque.</p>

            <?php if ($error !== ''): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>

                <button type="submit" class="btn">Se connecter</button>
            </form>
        </div>

    </main>

</body>

</html>