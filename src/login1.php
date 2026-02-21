<?php
$user = 'ioana';
$pass = '1504';

if ((isset($_COOKIE['username'])) && (isset($_COOKIE['password'])) && ($_COOKIE['username'] == $user) && ($_COOKIE['password'] == md5($pass))) {
    header('Location: pag1.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" type="text/css" href="style.css">
<title>Librăria de cățeluși</title>
<script type="text/javascript">
// Captcha Script
function generateCaptcha() {
    var a = Math.ceil(Math.random() * 9) + '';
    var b = Math.ceil(Math.random() * 9) + '';
    var c = Math.ceil(Math.random() * 9) + '';
    var d = Math.ceil(Math.random() * 9) + '';
    var e = Math.ceil(Math.random() * 9) + '';

    var code = a + b + c + d + e;
    document.getElementById("txtCaptcha").value = code;
    document.getElementById("CaptchaDiv").innerHTML = code;
}

function validateForm() {
    let username = document.forms["login"]["username"].value;
    let password = document.forms["login"]["password"].value;
    let generatedCaptcha = document.getElementById('txtCaptcha').value;
    let enteredCaptcha = document.getElementById('CaptchaInput').value;

    if (username == "") {
        alert("Username must be filled out");
        return false;
    }

    if (password == "") {
        alert("Password must be filled out");
        return false;
    }

    if (enteredCaptcha === "") {
        alert("Please Enter CAPTCHA Code.");
        return false;
    }

    if (generatedCaptcha !== enteredCaptcha) {
        alert("The CAPTCHA Code Does Not Match.");
        return false;
    }

    return true;
}
</script>
</head>
<body onload="generateCaptcha()">
<div align="center">
    <div id="container">
        <div id="banner"></div>
        <ul class="menu blue">
            <li class="current"><a href="index.php" title="">Acasă</a></li>
            <li><a href="DespreViațaCățelușilor.php" title="">Viața cățelușilor</a></li>
            <li><a href="DietaCățelușilor.php" title="">Dieta</a></li>
            <li><a href="Dresaj.php" title="">Dresaj</a></li>
            <li><a href="Îngrijire.php" title="">Îngrijire</a></li>
            <li><a href="UnCățelușPentruMine.php" title="">Cățelul meu</a></li>
            <li><a href="video.php" title="">Video</a></li>
            <li><a href="contact.php" title="">Contact</a></li>
        </ul>
       
        <h2>User Login</h2>
       
        <form name="login" action="/login.php" onsubmit="return validateForm()" method="post">
            Username: <input type="text" name="username"><br>
            Password: <input type="password" name="password"><br>
            Remember Me: <input type="checkbox" name="rememberme" value="1"><br>
            <div class="capbox">
                <div id="CaptchaDiv"></div>
                <div class="capbox-inner">
                    Type the number:<br>
                    <input type="hidden" id="txtCaptcha">
                    <input type="text" name="CaptchaInput" id="CaptchaInput" size="15"><br>
                </div>
            </div>
            <br><br>
            <input type="submit" value="Submit">
        </form>
    </div>
</div>
</body>
</html>
