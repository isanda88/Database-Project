<?php
$user='ioana';
$pass= '1504';
if((isset($_POST['username'])) && (isset($_POST['password']))){
    if(($_POST['username']==$user) && ($_POST['password']==$pass)){
    if(isset($_POST['rememberme'])){
        /* Set cookie to last 1 year */
        setcookie('username', $_POST['username'], time()+60*60*24*1);
        setcookie('password', md5($_POST['password']), time()+60*60*24*1);
        echo "Cookie setat!";

        echo "<a href='pag1.php'>HAI SĂ NE VEZI CĂȚEII!</a>";
    }else {
      
setcookie('username', $_POST['username'], time() + 15);

setcookie('password', md5($_POST['password']), time() + 15);

            echo "Remember me cookie not set!";
           
        
        echo "<a href='pag1.php'>HAI SĂ NE VEZI CĂȚEII!</a>";
         
    }
    
   
} else{
    echo "<p style='font-size:100px;'>Username/Password Invalid</p>";

    
}
}else{

echo "<a href='pag1.php'>HAI SĂ NE VEZI CĂȚEII!</a>";
    
}?>







 

<img src="images/targ.jpg" width="800" align="right">
<img src="images/adopt.jpg" width="650" align="left">


</div>
</div>
</body>
</html>
