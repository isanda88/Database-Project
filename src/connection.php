<?php

$host = "mysql_db";
$db = "images"; 
$username = "root"; 
$password = "toor"; 

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8";
    $con = new PDO($dsn, $username, $password);

    echo "Conexiune reușită!"; 
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>




