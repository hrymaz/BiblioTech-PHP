<?php

function delete(PDO $db, int $id): int
{
    $sql = "DELETE FROM ouvrages WHERE id = :id";

    $stmt = $db->prepare($sql);
    $stmt->execute([
        'id' => $id
    ]);

    return $stmt->rowCount();
}