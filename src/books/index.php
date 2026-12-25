<?php

session_start();

require_once __DIR__ . "/../../config/database.php";

if (!isset($_SESSION['username'])) {
    header('Location: ../login.php');
    exit;
}

$username = $_SESSION['username'];

$stmt = $db->query("SELECT * FROM ouvrages ORDER BY id DESC");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BiblioTech - Books</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>

<body>

    <svg style="display:none" xmlns="http://www.w3.org/2000/svg">

        <symbol id="logo" viewBox="0 0 24 24">
            <path d="M12 9C9 7 6 7 3 8v12c3-1 6-1 9 1 3-2 6-2 9-1V8c-3-1-6-1-9 1v12M12 9V5M12 5 8 3M12 5l4-2"/>
            <circle cx="7" cy="3" r="1"/>
            <circle cx="17" cy="3" r="1"/>
        </symbol>

        <symbol id="home" viewBox="0 0 24 24">
            <path d="M3 11 12 3l9 8M5 10v11h14V10M10 21v-6h4v6"/>
        </symbol>

        <symbol id="books" viewBox="0 0 24 24">
            <path d="M3 4h4v16H3zM7 7h4v13H7zM13 5l4-1 4 15-4 1zM2 22h20"/>
        </symbol>

        <symbol id="users" viewBox="0 0 24 24">
            <circle cx="9" cy="8" r="4"/>
            <path d="M2 21c0-4 3-7 7-7s7 3 7 7"/>
        </symbol>

        <symbol id="loan" viewBox="0 0 24 24">
            <path d="M4 19V5a2 2 0 0 1 2-2h13v8M19 17H6a2 2 0 0 0 0 4h5M14 18h8M19 15l3 3-3 3"/>
        </symbol>

        <symbol id="tags" viewBox="0 0 24 24">
            <path d="M3 3h8l10 10-8 8L3 11z"/>
            <circle cx="8" cy="8" r="1.5"/>
        </symbol>

        <symbol id="out" viewBox="0 0 24 24">
            <path d="M10 3H4v18h6M9 12h12M17 8l4 4-4 4"/>
        </symbol>

    </svg>

    <div class="dashboard">

        <aside class="sidebar">

            <h2 class="logo">
                <svg class="icon"><use href="#logo"/></svg>
                BiblioTech
            </h2>

            <nav>

                <a href="../dashboard.php">
                    <svg class="icon"><use href="#home"/></svg>
                    Dashboard
                </a>

                <a href="index.php" class="active">
                    <svg class="icon"><use href="#books"/></svg>
                    Books
                </a>

                <a href="../members/index.php">
                    <svg class="icon"><use href="#users"/></svg>
                    Users
                </a>

                <a href="../loans/index.php">
                    <svg class="icon"><use href="#loan"/></svg>
                    Loans
                </a>

                <a href="../categories/index.php">
                    <svg class="icon"><use href="#tags"/></svg>
                    Categories
                </a>

            </nav>

            <a href="../logout.php" class="logout">
                <svg class="icon"><use href="#out"/></svg>
                Logout
            </a>

        </aside>

        <main class="main-content">

            <header class="header">

                <div>
                    <h1>Books Management</h1>
                    <p>Manage all books in your library.</p>
                </div>

                <div class="avatar">
                    <?= htmlspecialchars(mb_strtoupper(mb_substr($username, 0, 1))) ?>
                </div>

            </header>

            <section class="books-section">

                <div class="section-header">

                    <h2>All Books</h2>

                    <a href="create.php">+ Add New Book</a>

                </div>

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>ISBN</th>
                            <th>Stock</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($books) > 0): ?>

                            <?php foreach ($books as $book): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars($book['id']) ?>
                                    </td>

                                    <td class="title">
                                        <?= htmlspecialchars($book['titre']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($book['auteur']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($book['ISBN']) ?>
                                    </td>

                                    <td>
                                        <span class="stock">
                                            <?= htmlspecialchars($book['nombre_exemplaires']) ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5">
                                    No books found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </section>

        </main>

    </div>

</body>
</html>
