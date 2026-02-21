

<?php
require_once 'connection.php';
echo "<table border = '1'>
<tr> 
<th>Title</th>
<th>Image</th>
</tr>";
$sql1="SELECT * FROM images";
foreach($con->query($sql1)as$row)
{
    echo"<tr>";
    echo "<td>".$row['title']."</td>";
    echo "<td>".$row['image']."</td>";

}


$sql = "CREATE TRIGGER MysqlTrigger3 BEFORE INSERT ON images FOR EACH ROW

BEGIN
INSERT INTO images_update(title,status,edtime) VALUES(new.title,'UPDATED',NOW());
END;";
$stmt = $con->prepare($sql);
$stmt->execute();

$title = "canecorso";
$title = "/images/canecorso.jpg";
$sql2 = "CALL insertImages('{$title}','{$image}')";
$q = $con -> query ($sql2);
if($q)

{
    echo "Datele au fost inserate cu succes";
}
else{
    echo "vai vai vai";
}

echo "<br><br>";
echo "<table border = '1'>
<tr>
<th>Title</th>
<th>Image</th>
</tr>";

$sql3 = "SELECT * FROM images";
foreach ($con->query($sql3)as$row)
{
    echo "<tr>";
    echo "<td>".$row['title']."</td>";
    echo "<td>".$row['image']."</td>";

}
$sql4 = "SELECT * FROM images_update";
foreach ($con->query($sql4)as$row)

{
    echo "<tr>";
    echo "<td>".$row['title']."</td>";
    echo "<td>".$row['status']."</td>";
    echo "<td>".$row['edtime']."</td>";

}




?>