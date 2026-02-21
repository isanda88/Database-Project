


<!DOCTYPE>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Test</title>
<link rel='stylesheet' type='text/css' href='style.css' />

<script language="JavaScript">

<!-- Begin

var numQues = 8;


var numChoi = 3;


var answers = new Array(8);
var rezultat = new Array(2);
var response = new Array();
var final = 0;

answers[0] = "a) Companie și companie";



answers[1] = "a) Sunt acasă aproape tot timpul";


answers[2] = "b) Da, am avut alte animale de companie";



answers[3] = "a) Cel puțin o oră pe zi";


answers[4] = "a) Casă cu curte mare";


answers[5] = "a) Da, fără probleme";


answers[6] = "d) Nu am preferințe de dimensiune";

answers[7] = "Da, sunt pregătit să-mi asum această responsabilitate pe termen lung";


function getScore(form) {
  var score = 0;
  var currElt;
  var currSelection;
  for (i=0; i<numQues; i++) {
    currElt = i*numChoi;
    for (j=0; j<numChoi; j++) {
      currSelection = form.elements[currElt + j];
      if (currSelection.checked) {
        if (currSelection.value == answers[i]) {
          score++;
          break;
        }
      }
    }
  }
  score = Math.round(score/numQues*100);
  form.percentage.value = score + "%";
  final=score;
  var correctAnswers = "";
  for (i=1; i<=numQues; i++) {
    correctAnswers += i + ". " + answers[i-1] + "\r\n";
  }
  form.solutions.value = correctAnswers;
  
}

//  End -->
</script>


</head>
<body>
<div align="center">
<div id="container">
<div id="banner"></div>
<ul class="menu blue">
<li><a href="DespreViațaCățelușilor.php" title="">Viața cățelușilor</a></li>
	<li><a href="DietaCățelușilor.php" title="" >Dieta</a></li>
	<li><a href="Dresaj.php" title="">Dresaj</a></li>   
    <li><a href="Îngrijire.php" title="">Investigatii</a></li>
    <li><a href="UnCățelușPentruMine.php" title="">Cățelul meu</a></li>
	<li><a href="video.php" title="">Video</a></li>
</ul>
<div id="continut">
	
    <div style=" padding-left:30px; padding-right:30px; padding-bottom:30px; padding-top:20px;">


	
<h3>Poți adopta un suflet?</h3>


<form method="post" name="quiz">
1.  Care este motivul principal pentru dorința dvs. de a adopta un cățeluș?
<ul style="margin-top: 1pt; list-style: none;">
 <li><input type="radio" name="q1" value="a) Companie și companie"> (a) Companie și companie </li>
 <li><input type="radio" name="q1" value="b) Pentru copiii mei"> (b) Pentru copiii mei  </li>
 <li><input type="radio" name="q1" value="c) Să îmi fie un companion de alergat"> (c) Să îmi fie un companion de alergat </li>
</ul>

2. Cât timp petreceți în mod obișnuit acasă în timpul zilei?
<ul style="margin-top: 1pt; list-style: none;">
 <li><input type="radio" name="q2" value="a) Sunt acasă aproape tot timpul"> (a) Sunt acasă aproape tot timpul </li>
 <li><input type="radio" name="q2" value="b) Aproximativ jumătate din zi"> (b) Aproximativ jumătate din zi </li>
 <li><input type="radio" name="q2" value="c) Foarte puțin timp"> (c) Foarte puțin timp </li>
</ul>

3. Aveți experiență anterioară în creșterea sau îngrijirea unui animal de companie?
<ul style="margin-top: 1pt; list-style: none;">
 <li><input type="radio" name="q3" value="a) Da, am avut câini înainte"> (a) Da, am avut câini înainte</li>
 <li><input type="radio" name="q3" value="b) Da, am avut alte animale de companie"> (b) Da, am avut alte animale de companie </li>
 <li><input type="radio" name="q3" value="c) Nu, dar am citit și m-am documentat despre creșterea câinilor"> (c) Nu, dar am citit și m-am documentat despre creșterea câinilor </li>
 <li><input type="radio" name="q3" value="d) Nu, nu am experiență anterioară"> (c) Nu, nu am experiență anterioară </li>
</ul>

4.Câte ore pe zi sunteți dispus să alocați plimbărilor și exercițiilor fizice pentru cățeluș?
<ul style="margin-top: 1pt; list-style: none;">
 <li><input type="radio" name="q4" value="a) Cel puțin o oră pe zi"> (a) Cel puțin o oră pe zi </li>
 <li><input type="radio" name="q4" value="b) Aproximativ 30 de minute pe zi "> (b) Aproximativ 30 de minute pe zi </li>
 <li><input type="radio" name="q4" value="c) Depinde de programul meu zilnic"> (c) Depinde de programul meu zilnic</li>
</ul>

5. Cum ați descrie mediul în care locuiți?
<ul style="margin-top: 1pt; list-style: none;">
 <li><input type="radio" name="q5" value="a) Casă cu curte mare"> (a) Casă cu curte mare </li>
 <li><input type="radio" name="q5" value="b) Apartament mic în oraș"> (b) Apartament mic în oraș  </li>
 <li><input type="radio" name="q5" value="c) Casă cu grădină mică"> (c) Casă cu grădină mică </li>
</ul>

6. Sunteți pregătit să alocați resurse financiare pentru îngrijirea veterinară regulată a cățelușului?
<ul style="margin-top: 1pt; list-style: none;">
 <li><input type="radio" name="q6" value="a) Da, fără probleme"> (a) Da, fără probleme </li>
 <li><input type="radio" name="q6" value="b) Aș prefera să evit costurile mari"> (b) Aș prefera să evit costurile mari </li>

</ul>

7. Ce dimensiune de cățeluș preferați?
<ul style="margin-top: 1pt; list-style: none;">
 <li><input type="radio" name="q7" value="a) Mic"> (a) Mic </li>
 <li><input type="radio" name="q7" value="b) Mediu"> (b) Mediu </li>
 <li><input type="radio" name="q7" value="c) Mare"> (c) Mare</li>
 <li><input type="radio" name="q7" value="d) Nu am preferințe de dimensiune"> (d) Nu am preferințe de dimensiune</li>
 
</ul>


8. Sunteți pregătit să vă angajați să îngrijiți cățelușul pe întreaga durată a vieții sale (care poate fi de 10-15 ani sau mai mult)?
<ul style="margin-top: 1pt; list-style: none;">
 <li><input type="radio" name="q8" value="a) Da, sunt pregătit să-mi asum această responsabilitate pe termen lung"> (a) Da, sunt pregătit să-mi asum această responsabilitate pe termen lung</li>
 <li><input type="radio" name="q8" value="b) Nu sunt pregătit/ă pentru un angajament pe termen lung"> (b) Nu sunt pregătit/ă pentru un angajament pe termen lung </li>
 
</ul>			
			
<input type="button" value="Scorul tau" onClick="getScore(this.form)">
<input type="reset" value="Reia intrebarile">
<p><strong>Scorul dumneavoastra la acest test este <input class="bgclr" type="text" size="5" name="percentage" ></strong><br><br>

<p><strong>Raspunsuri corecte:</strong></p>
<textarea class="bgclr" name="solutions" wrap="virtual" rows="11" cols="45" disabled style="color: #FFF; background-color:#061018; border:0px; font-weight:bold">
Aici vor apărea răspunsurile corecte, după completarea testului.
</textarea>

</form>		
	
	
	

	</div>


	</div>
</div>
</body>
</html>
