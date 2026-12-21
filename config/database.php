<?php 

$dsn = 'mysql:host=db;dbname=bibliotech_php;charset=utf8mb4';
$user = 'bibliotech'; 
$password = 'biblio123'; 

try {
     $db = new PDO($dsn, $user, $password); 
     $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     
     echo "Database connected successfully!";
} catch (PDOException $e) {
    echo 'Caught error: ' . $e->getMessage() ; 
}
?>