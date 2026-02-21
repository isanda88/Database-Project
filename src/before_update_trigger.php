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

$sql="CREATE TRIGGER MysqlTrigger1 BEFORE UPDATE ON images FOR EACH ROW
BEGIN
SET NEW.title=UPPER(NEW.title)
END;";
$stmt=$con->prepare($sql);
$stmt->execute();

$title = "canecorso";
$image = "/images/canecorso.jpg";

$sql2 = "CALL UpdateImages('{$title}','{$image}')";
$q = $con->query($sql2);

if($q)
echo "Imaginea a fost modificata cu succes";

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

?>