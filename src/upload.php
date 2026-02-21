<?php
require_once 'connection.php';
$title='Caine nou adaugat';
$image='images/pitbull.jpg';
$sql="CALL insertImages('{$title}', '{$image}')";
$q=$con->query($sql);
if($q)
    echo "Data was successfully inserted!";