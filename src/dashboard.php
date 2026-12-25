<?php

session_start();

require_once __DIR__ . "/members/delete.php";
require_once __DIR__ . "/../config/database.php";

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['action'] ?? "";
    if ($name == "supprimer") {
        try {
            $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
            $rouconte = delete($db, $id);
            header('Location: dashboard.php');
            exit;
        } catch (PDOException $th) {
            echo '' . $th->getMessage() . '';
        }
    }
}
$username = $_SESSION['username'];

$search = trim($_GET['search'] ?? '');

$stmt = $db->prepare("
    SELECT * FROM ouvrages
    WHERE titre LIKE :titre
    OR auteur LIKE :auteur
    OR ISBN LIKE :isbn
");

$stmt->execute([
    'titre' => "%$search%",
    'auteur' => "%$search%",
    'isbn' => "%$search%"
]);

$books = $stmt->fetchAll(PDO::FETCH_ASSOC);


require_once '../config/database.php';

$totalBooks = $db->query("SELECT COUNT(*) FROM ouvrages")->fetchColumn();

$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();

$totalLoans = $db->query("SELECT COUNT(*) FROM prets")->fetchColumn();

$availableBooks = $db->query("
    SELECT COUNT(*) 
    FROM ouvrages 
    WHERE nombre_exemplaires > 0
")->fetchColumn();

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiblioTech - Dashboard</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>

<body>

    <svg style="display:none" xmlns="http://www.w3.org/2000/svg">
        <symbol id="logo" viewBox="0 0 24 24">
            <path d="M12 9C9 7 6 7 3 8v12c3-1 6-1 9 1 3-2 6-2 9-1V8c-3-1-6-1-9 1v12M12 9V5M12 5 8 3M12 5l4-2" />
            <circle cx="7" cy="3" r="1" />
            <circle cx="17" cy="3" r="1" />
        </symbol>
        <symbol id="home" viewBox="0 0 24 24">
            <path d="M3 11 12 3l9 8M5 10v11h14V10M10 21v-6h4v6" />
        </symbol>
        <symbol id="books" viewBox="0 0 24 24">
            <path d="M3 4h4v16H3zM7 7h4v13H7zM13 5l4-1 4 15-4 1zM2 22h20" />
        </symbol>
        <symbol id="users" viewBox="0 0 24 24">
            <circle cx="9" cy="8" r="4" />
            <path d="M2 21c0-4 3-7 7-7s7 3 7 7M16 4a4 4 0 0 1 0 8M18 15c3 1 4 3 4 6" />
        </symbol>
        <symbol id="loan" viewBox="0 0 24 24">
            <path d="M4 19V5a2 2 0 0 1 2-2h13v8M19 17H6a2 2 0 0 0 0 4h5M14 18h8M19 15l3 3-3 3" />
        </symbol>
        <symbol id="check" viewBox="0 0 24 24">
            <path d="M5 3h14v18l-7-4-7 4zM9 10l2 2 4-4" />
        </symbol>
        <symbol id="tags" viewBox="0 0 24 24">
            <path d="M3 3h8l10 10-8 8L3 11z" />
            <circle cx="8" cy="8" r="1.5" />
        </symbol>
        <symbol id="out" viewBox="0 0 24 24">
            <path d="M10 3H4v18h6M9 12h12M17 8l4 4-4 4" />
        </symbol>
        <symbol id="edit" viewBox="0 0 24 24">
            <path d="M4 20l1-5L16 4l4 4L9 19zM13 7l4 4" />
        </symbol>
        <symbol id="trash" viewBox="0 0 24 24">
            <path d="M4 7h16M9 7V4h6v3M6 7l1 14h10l1-14" />
        </symbol>
    </svg>

    <div class="dashboard">

        <aside class="sidebar">
            <h2 class="logo"><svg class="icon">
                    <use href="#logo" />
                </svg> BiblioTech</h2>

            <nav>
                <a href="dashboard.php" class="active"><svg class="icon">
                        <use href="#home" />
                    </svg>Dashboard</a>
                <a href="books/index.php"><svg class="icon">
                        <use href="#books" />
                    </svg>Books</a>
                <a href="loans.php"><svg class="icon">
                        <use href="#loan" />
                    </svg>Loans</a>
                <a href="categories.php"><svg class="icon">
                        <use href="#tags" />
                    </svg>Categories</a>
            </nav>

            <a href="logout.php" class="logout"><svg class="icon">
                    <use href="#out" />
                </svg>Logout</a>
        </aside>

        <main class="main-content">

            <header class="header">
                <div>
                    <h1>Bonjour, <?= htmlspecialchars($username) ?></h1>
                    <p>Votre bibliothèque, en un coup d’œil.</p>
                </div>
                <div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr($username, 0, 1))) ?></div>
            </header>

            <section class="stats">
                <div class="stat-card">
                    <svg class="icon">
                        <use href="#books" />
                    </svg>
                    <p>Total Books</p>
                    <h2><?= $totalBooks ?></h2>
                </div>

                <div class="stat-card">
                    <svg class="icon">
                        <use href="#users" />
                    </svg>
                    <p>Total Users</p>
                    <h2><?= $totalUsers ?></h2>
                </div>

                <div class="stat-card">
                    <svg class="icon">
                        <use href="#loan" />
                    </svg>
                    <p>Total Loans</p>
                    <h2><?= $totalLoans ?></h2>
                </div>

                <div class="stat-card">
                    <svg class="icon">
                        <use href="#check" />
                    </svg>
                    <p>Available Books</p>
                    <h2><?= $availableBooks ?></h2>
                </div>
            </section>

            <section class="books-section">

                <div class="section-header">
                    <h2>Recent Books</h2>
                    <style>
                        .section-header form {
                            display: flex;
                            flex: 1;
                            max-width: 440px;
                            padding: 5px;
                            background: #fff;
                            border: 1px solid #e8dfcc;
                            border-radius: 50px;
                        }

                        .section-header form:focus-within {
                            border-color: #e9ae43;
                            box-shadow: 0 0 0 3px rgba(233, 174, 67, 0.3);
                        }

                        .section-header input[type="search"] {
                            flex: 1;
                            min-width: 0;
                            padding: 8px 16px;
                            border: none;
                            outline: none;
                            background: transparent;
                            border-radius: 30px;
                            font: inherit;

                        }

                        .section-header button {
                            padding: 9px 22px;
                            border: none;
                            border-radius: 50px;
                            background: #0b6e69;
                            color: #fff;
                        }

                        .section-header button:hover {
                            background: #14302e;
                        }

                        @media (max-width: 720px) {
                            .section-header {
                                flex-wrap: wrap;
                            }

                            .section-header form {
                                order: 3;
                                flex-basis: 100%;
                                max-width: none;
                            }
                        }
                    </style>
                    <form method="GET" action="dashboard.php">
                        <input type="search" name="search" placeholder="Search books..."
                            value="<?= htmlspecialchars($search) ?>">

                        <button type="submit">Search</button>
                    </form>

                    <a href="dashboard.php">View All</a>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>ISBN</th>
                            <th>Stock</th>
                            <th colspan="2">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $query = $db->query("SELECT * FROM ouvrages");
                        foreach ($books as $row) {
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($row["id"]) ?></td>
                                <td class="title"><?= htmlspecialchars($row["titre"]) ?></td>
                                <td><?= htmlspecialchars($row["auteur"]) ?></td>
                                <td><?= htmlspecialchars($row["ISBN"]) ?></td>
                                <td><span class="stock"><?= htmlspecialchars($row["nombre_exemplaires"]) ?></span></td>
                                <td>
                                    <button class="Edite" data-id="<?= $row['id'] ?>"><svg class="icon">
                                            <use href="#edit" />
                                        </svg>Edit</button>
                                </td>
                                <td>
                                    <button class="supprimer" data-id="<?= $row['id'] ?>"><svg class="icon">
                                            <use href="#trash" />
                                        </svg>Supprimer</button>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>

                <form method="POST" hidden id="formSupprimer">
                    <input type="hidden" name="action" value="supprimer">
                    <input id="idName" type="hidden" name="id">
                    <p>Supprimer ce livre ?</p>
                    <input type="submit" value="Supprimer">
                    <button type="button" onclick="this.form.hidden = true">Annuler</button>
                </form>

            </section>

        </main>

    </div>
    <script>
        const idName = document.querySelector("#idName");
        const formSupprimer = document.querySelector("#formSupprimer");

        document.querySelectorAll(".supprimer").forEach(button => {
            button.addEventListener("click", function () {
                idName.value = this.dataset.id;
                formSupprimer.hidden = false;
            });
        });

        document.querySelectorAll(".Edite").forEach(button => {
            button.addEventListener("click", function () {
                const id = this.dataset.id;
                const name = prompt("Enter new author name:");

                if (name === null || name.trim() === "") {
                    return;
                }

                window.location.href =
                    `members/edit.php?id=${id}&name=${encodeURIComponent(name)}`;
            });
        });
    </script>

</body>

</html>