<?php
require_once 'connection.php';

if (!empty($_GET['title'])) {  
    try {
        $title = $_GET['title']; 
        $image = 'images/pisica.jpg';  

        
        $stmt = $con->prepare("CALL UpdateImages(?, ?)");  
        $stmt->execute([$title, $image]);

        if ($stmt->rowCount() > 0) {
            echo "Imaginea pentru '$title' a fost înlocuită cu pisica!";
        } else {
            echo "Eroare: Titlul '$title' nu a fost găsit sau imaginea era deja 'pisica.jpg'.";
        }

    
    } catch (PDOException $e) {
        echo "Eroare: " . $e->getMessage();
    }
} else {
    echo "Eroare: Titlul nu a fost specificat.";
}

$con = null; 
?>
