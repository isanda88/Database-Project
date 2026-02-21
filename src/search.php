
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv='Content-Type' content='text/html; charset=iso-8859-1' />
    <link rel='stylesheet' type='text/css' href='style.css' />
    <title>Librăria de cățeluși </title>
</head>
<body>
<div align="center">
    <div id="container">
        <div id="banner"></div>
        <ul class="menu blue">
            <li><a href="DespreViațaCățelușilor.php" title="">Viața cățelușilor</a></li>
            <li><a href="Dietacățelușilor.php" title="">Dieta</a></li>
            <li><a href="Dresaj.php" title="">Dresaj</a></li>
            <li><a href="Îngrijire.php" title="">îngrijire</a></li>
            <li><a href="UnCățelușPentruMine.php" title="">Cățelul meu</a></li>
          
            <li><a href="contact.php" title="">Contact</a></li>
            <li><a href="login1.php" title="">Login</a></li>
        </ul>

        <?php
        include "connection.php";
        $sql = "SELECT * FROM images ";
        if (isset($_POST["search"])) {
            $search_term = mysqli_real_escape_string($con, $_POST["search_box"]);
            $sql .= "WHERE title='{$search_term}' OR image='{$search_term}'";
        }

        $query = mysqli_query($con, $sql) or die(mysqli_error($con));
        ?>

        <table width="70" cellpadding="4" cellspacing="4">
            <tr>
                <th>Title</th>
                <th>Image</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?php echo $row["title"]; ?></td>
                    <td><img src="<?php echo $row["image"]; ?>" alt="<?php echo $row["title"]; ?>" width="500" height="500"></td>
                </tr>

            <?php }  ?>
        </table>

        <button onclick="goBack()">Go Back to Login</button>

        <script>
            function goBack() {
                window.location.href = "pag1.php";
            }
        </script>
    </div>
</div>
</body>
</html>
