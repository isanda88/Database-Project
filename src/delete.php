<?php
require_once 'connection.php';

if (!empty($_GET['title'])) {  
    try {
        $stmt = $con->prepare("CALL deleteImages(?)");  
        $stmt->execute([$_GET['title']]);

        if ($stmt->rowCount() > 0) {
            echo "Imaginea '{$_GET['title']}' a fost ștearsă cu succes!";
        } else {
            echo "Eroare: Titlul '{$_GET['title']}' nu a fost găsit în baza de date.";
        }

        
       
       
    } catch (PDOException $e) {
        echo "Eroare: " . $e->getMessage();
    }
} else {
    echo "Eroare: Titlul nu a fost specificat.";
}

$con = null; 
?>
