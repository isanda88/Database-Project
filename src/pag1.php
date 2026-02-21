<?php
session_start();
$user = 'ioana';
$pass = '1504';

if (isset($_COOKIE['username']) && isset($_COOKIE['password'])) {
    if ($_COOKIE['username'] != $user || $_COOKIE['password'] != md5($pass)) {
        echo "Wrong cookie :(";
    } else {
        echo "BINE AI VENIT " . htmlspecialchars($_COOKIE['username']);
    }
} else {
    header('Location: login.php');
    exit();
}
?>

<a href="logout.php">Logout</a>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv='Content-Type' content='text/html; charset=iso-8859-1' />
    <link rel='stylesheet' type='text/css' href='style.css' />
    <title>Libraria de catelusi</title>
    <style>
        img.puppy {
            width: 300px;  
            height: auto;  
        }
    </style>
</head>
<body>
<div align="center">
    <div id="container">
        <div id="banner"></div>
        <ul class="menu red">
            <li><a href="DietaCățelușilor.php" title="">Dieta</a></li>
            <li><a href="Dresaj.php" title="">Dresaj</a></li>
            <li><a href="Îngrijire.php" title="">Îngrijire</a></li>
            <li><a href="UnCățelușPentruMine.php" title="">Cățelul meu</a></li>
            <li><a href="contact.php" title="">Contact</a></li>
            <li><a href="login1.php" title="">Login</a></li>
            <li><a href="index.php" title="">Acasă</a></li>
            <?php
            if (isset($_SESSION['username'])) {
                echo "<li><a href='index.php'>Home</a></li>";
                echo "<li><a href='logout.php'>Logout</a></li>";
            }
            ?>
        </ul>

        <?php 
        include 'connection.php';

        try {
            
            $sql = 'SELECT * FROM images;';
            $query = $con->prepare($sql);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Database error: " . $e->getMessage());
        }
        ?>

        <table width="30%" cellpadding="4" cellspacing="4" rules="rows">
            <tr>
                <th>Nume</th>
                <th>Imagine</th>
                <th align="center">Actions</th>
            </tr>
            <?php foreach ($results as $row) { ?>
            <tr style="border-bottom: 1px solid black;">
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td>
                    <img src="<?php echo htmlspecialchars($row['image']); ?>" class="puppy" onerror="this.src='default.jpg';">
                </td>
                <td> 
                    <a href="view.php?id=<?php echo $row['id']; ?>">View</a>
                    <a href="edit.php?title=<?php echo urlencode($row['title']); ?>">Edit</a>

                    <a href="delete.php?title=<?php echo urlencode($row['title']); ?>" onclick="return confirm('Sigur vrei să ștergi această imagine?');">Delete</a>

                </td>           
            </tr>




            
            <?php } ?>   
        </table>

        <br><br>  
        <a href="upload.php">Insereaza o imagine in baza de date cu PDO</a>
    </div>
</div>
</body>
</html>


<?php
require_once 'connection.php';


echo "<h2>Lista cățeilor</h2>";
echo "<table border='1'>
<tr> 
    <th>Title</th>
    <th>Image</th>
</tr>";

$sql = "SELECT * FROM images";
foreach ($con->query($sql) as $row) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
    echo "<td><img src='" . htmlspecialchars($row['image']) . "' width='100'></td>";
    echo "</tr>";
}

echo "</table>";
?>


<?php
echo "<h2>Istoric modificări (Trigger-e MySQL)</h2>";
echo "<table border='1'>
<tr>
    <th>Title</th>
    <th>Status</th>
    <th>Data modificării</th>
</tr>";

$sql2 = "SELECT * FROM images_update ORDER BY edtime DESC";
foreach ($con->query($sql2) as $row) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
    echo "<td>" . htmlspecialchars($row['status']) . "</td>";
    echo "<td>" . htmlspecialchars($row['edtime']) . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
