<?php 

require_once __DIR__ . "/../../config/database.php";

$id = $_GET["id"] ??  "";
$name = $_GET["name"] ?? "";

function updateAuthor(PDO $pdo, int $id, string $name): int {
         $query = "UPDATE ouvrages SET auteur = :name WHERE id = :id";
         $stmt = $pdo->prepare( $query );
         $stmt->execute([
             'id' => $id ,
             'name' => $name 
          ]);
        return $stmt->rowCount();

}
if ($id && $name !== "") {

    $result = updateAuthor($db, $id, $name);

    header("Location: ../dashboard.php");
    exit;

}
echo "Missing information";
?>
