<?php
$host = getenv('DB_HOST') ?: "localhost";
$dbname = getenv('DB_NAME') ?: "your_database_name";
$username = getenv('DB_USER') ?: "your_username";
$password = getenv('DB_PASS') ?: "your_password";
try{
    $conn=new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    die("Erreur DB : " . $e->getMessage());
}
?>