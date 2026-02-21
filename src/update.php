<?php
require_once 'connection.php';
$title='akita';
$image='images/akita.jpg';
$sql="CALL UpdateImages('{$title}', '{$image}')";
$q=$con->query($sql);
if($q)
    echo "Modificarea a fost facuta!";

    