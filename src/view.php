<!DOCTYPE html>
<html>
<head>
    <meta http-equiv='Content-Type' content='text/html; charset=iso-8859-1' />
    <link rel='stylesheet' type='text/css' href='style.css' />
</head>
<body>
    <?php
    include 'connection.php';

    // Verifică dacă ID-ul există în URL și este un număr valid
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        die("ID invalid!");
    }

    try {
       
        $sql = "SELECT * FROM images WHERE id = :id";
        $query = $con->prepare($sql);
        $query->bindParam(':id', $_GET['id'], PDO::PARAM_INT);
        $query->execute();
        $row = $query->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            die("Imaginea nu a fost găsită!");
        }

        echo "<h2>Nume: " . htmlspecialchars($row['title']) . "</h2>";
        echo "<img src='" . htmlspecialchars($row['image']) . "' width='300' height='auto' onerror=\"this.src='default.jpg';\"><br/>";
    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
    ?>

    <br>
    <a href="login1.php">Back</a>
</body>
</html>
