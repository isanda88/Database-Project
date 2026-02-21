<?php
require_once "connection.php";

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['upload'])) {
    if (!empty($_FILES['image']['name']) && !empty($_POST['text'])) {
        $uploadDir = "./images/";
        $fileName = md5(uniqid(time())) . basename($_FILES['image']['name']);
        $target = $uploadDir . $fileName;
        $text = htmlspecialchars($_POST['text'], ENT_QUOTES, 'UTF-8');

        try {
            // Inserăm datele în baza de date folosind PDO
            $sql = "INSERT INTO images (title, image) VALUES (:title, :image)";
            $stmt = $con->prepare($sql);
            $stmt->bindParam(':title', $text, PDO::PARAM_STR);
            $stmt->bindParam(':image', $target, PDO::PARAM_STR);
            $stmt->execute();

            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                //
               
                
            } else {
                $msg = "Eroare la încărcarea fișierului!";
            }
        } catch (PDOException $e) {
            die("Eroare BD: " . $e->getMessage());
        }
    } else {
        $msg = "Completați toate câmpurile!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv='Content-Type' content='text/html; charset=iso-8859-1' />
    <link rel='stylesheet' type='text/css' href='style.css' />
    <title>Librăria de cățeluși</title>
</head>
<body>
<div align="center">
    <div id="container">
        <div id="banner"></div>
        <ul class="menu blue">
            <li><a href="DespreViațaCățelușilor.php" title="">Viața cățelușilor</a></li>
            <li><a href="DietaCățelușilor.php" title="">Dieta</a></li>
            <li><a href="Dresaj.php" title="">Dresaj</a></li>
            <li><a href="Îngrijire.php" title="">Îngrijire</a></li>
            <li><a href="UnCățelușPentruMine.php" title="">Cățelul meu</a></li>
            <li><a href="contact.php" title="">Contact</a></li>
            <li><a href="login1.php" title="">Login</a></li>
            <li><a href="index.php" title="">Acasă</a></li>
        </ul>

        <h1>Imaginea a fost incarcata</h1>

        
        <a href="pag1.php">Înapoi</a>
    </div>
</div>
</body>
</html>
