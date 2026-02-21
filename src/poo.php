<?php
// Definirea clasei Dog
class Dog {
    private $nume;
    private $rasa;

    public function __construct($nume, $rasa) {
        $this->nume = $nume;
        $this->rasa = $rasa;
    }

    public function getnume() {
        return $this->nume;
    }

    public function getrasa() {
        return $this->rasa;
    }

    public function displayInfo() {
        echo "<p>nume: " . $this->nume . "<br>";
        echo "rasa: " . $this->rasa . "</p>";
    }
}

// Crearea unor instanțe ale clasei Dog
$dogs = [
    new Dog("Rex", "German Shepherd"),
    new Dog("Bella", "Labrador"),
    new Dog("Charlie", "Beagle"),
    new Dog("Molly", "Poodle"),
    new Dog("Max", "Bulldog")
];
?>

<!DOCTYPE html>
<html lang="ro">
<head>
<meta http-equiv='Content-Type' content='text/html; charset=iso-8859-1' />
<link rel='stylesheet' type='text/css' href='style.css' />
<title>Librăria de cățeluși</title>
</head>
<body>
<div align="center">
<div id="container">
<div id="banner"></div>
<ul class="menu blue">
    <li><a href="DespreViațaCățelușilor.php" title="">Viața cățelușilor</a></li>
    <li><a href="DietaCățelușilor.php" title="">Dieta</a></li>
    <li><a href="Dresaj.php" title="">Dresaj</a></li>   
    <li><a href="Îngrijire.php" title="">Îngrijire</a></li>
    <li><a href="UnCățelușPentruMine.php" title="">Cățelul meu</a></li>
    <li><a href="video.php" title="">Video</a></li>
    <li><a href="contact.php" title="">Contact</a></li>
    <li><a href="login1.php" title="">Login</a></li>
    <li><a href="index.php" title="">Acasă</a></li>
</ul>

<h1>Informații despre câini</h1>














<?php
// Afișarea informațiilor despre câini
foreach ($dogs as $dog) {
    $dog->displayInfo();
}
?>

<br><br><br><br>

</div>
</div>
</div>
</body>
</html>
