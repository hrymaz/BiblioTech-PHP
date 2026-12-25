<?php

session_start();

require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['username'])) {
    header('Location: ../login.php');
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {

    $titre = trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $isbn = trim($_POST['ISBN']);

    $nombre = filter_input(
        INPUT_POST,
        'nombre_exemplaires',
        FILTER_VALIDATE_INT
    );

    if (
        $titre !== '' &&
        $auteur !== '' &&
        $isbn !== '' &&
        $nombre !== false &&
        $nombre !== null &&
        $nombre >= 0
    ) {

        $stmt = $db->prepare("
            INSERT INTO ouvrages
            (titre, auteur, ISBN, nombre_exemplaires)
            VALUES (:titre, :auteur, :isbn, :nombre)
        ");

        $stmt->execute([
            'titre' => $titre,
            'auteur' => $auteur,
            'isbn' => $isbn,
            'nombre' => $nombre
        ]);

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/create.css">
    <title>Ajouter un livre</title>
</head>

<body>

    <h1>Ajouter un nouveau livre</h1>

    <form action="" method="POST">

        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" required>

        <br><br>

        <label for="auteur">Auteur</label>
        <input type="text" id="auteur" name="auteur" required>

        <br><br>

        <label for="ISBN">ISBN</label>
        <input type="text" id="ISBN" name="ISBN" required>

        <br><br>

        <label for="nombre_exemplaires">Nombre d'exemplaires</label>
        <input type="number" id="nombre_exemplaires"
               name="nombre_exemplaires" min="0" required>

        <br><br>

        <button type="submit">Ajouter le livre</button>

        <a href="index.php">Books</a>

    </form>

</body>
</html>
