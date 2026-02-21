<?php

$hostname = 'localhost';

$username = 'ioana';

$password = '1504';
try {



    $dbh = new PDO("mysql:host=$hostname;dbname=flori", $username, $password);

    echo 'Conectat la baza de date<br />';
   
    $count = $dbh->exec("INSERT INTO images(id,title,image) VALUES ('canecorso', 'Bingo','C:\Users\sandu\Downloads\BAZEDATE1_MOD_P1\src\images\canecorso.jpg')");
   
    echo $count;
    
    $dbh = null;
}
catch(PDOException $e)
{
    echo $e->getMessage();
}
?>