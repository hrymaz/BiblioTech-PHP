<?php 
require_once  __DIR__ ."/../config/database.php";
$name = $_POST['name'] ??  '';
$email = $_POST['email'] ?? '';
$password = $_POST["password"] ?? '';

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);



$sql = "INSERT INTO users (username, password)
        VALUES (:username, :password)";

$stmt = $db->prepare($sql);

$stmt->execute([
    'username' => $username,
    'password' => $hashedPassword
]); 
echo 'User created successfully!';
?> 