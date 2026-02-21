<?php
$cookie_name="ioana";
$cookie_value="1504";
$exp_time=time()+(60*60*8);
setcookie($cookie_name, $cookie_value, $exp_time);
if(!isset($_COOKIE[$cookie_name])){
    echo "Cookie named '" . $cookie_name . "' is not set!";
}else{
    echo "Cookie '" . $cookie_name . "' is set!<br>";
    echo "Value is: " . $_COOKIE[$cookie_name];
}

echo "<a href='delete.php'>Delete the cookie</a>"
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="iso-8859-1">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Librăria de cățeluși</title>
</head>
<body>
    <div align="center">
        <div id="container">
            <div id="banner"></div>
            <ul class="menu blue">
                <li><a href="DespreViațaCățelușilor.php" title="">Viața cățelușilor</a></li>
                <li><a href="Dietacățelușilor.php" title="">Dieta</a></li>
                <li><a href="Dresaj.php" title="">Dresaj</a></li>
                <li><a href="Îngrijire.php" title="">Îngrijire</a></li>
                <li><a href="UnCățelușPentruMine.php" title="">Cățelul meu</a></li>
                <li><a href="contact.php" title="">Contact</a></li>
                <li><a href="login1.php" title="">Login</a></li>
            </ul>

            <?php
            if (!isset($_COOKIE[$cookie_name])) {
                echo "Cookie named '" . $cookie_name . "' is not set!";
            } else {
                echo "Cookie '" . $cookie_name . "' is set!<br>";
                echo "Value is: " . $_COOKIE[$cookie_name];
            }
            ?>
             <br></br>
            
        </div>
    </div>
</body>
</html>
