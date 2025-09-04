<?php

session_start();

$ans01 = filter_input(INPUT_POST, 'ans01');
$ans02 = filter_input(INPUT_POST, 'ans02');
$ans03 = filter_input(INPUT_POST, 'ans03');
$ans04 = filter_input(INPUT_POST, 'ans04');
$ans05 = filter_input(INPUT_POST, 'ans05');
$ans06 = filter_input(INPUT_POST, 'ans06');
$ans07 = filter_input(INPUT_POST, 'ans07');
$ans08 = filter_input(INPUT_POST, 'ans08');
$ans09 = filter_input(INPUT_POST, 'ans09');
$ans10 = filter_input(INPUT_POST, 'ans10');

//$wrong = array();
$score =0;
$wrong = array();
     
     //check answer 1
 
$a= stripos($ans01, $_SESSION['quiz']['one']['answer']);
if ($a === false){
  $wrong[] = $_SESSION['quiz']['one']['question'];
}else {
  $score++;
}

//check answer 2
$b= stripos($ans02, $_SESSION['quiz']['two']['answer']);
if ($b === false ){
$wrong[] = $_SESSION['quiz']['two']['question'];
}else{
   $score++;
}

//check answer 3
$c= stripos($ans03, $_SESSION['quiz']['three']['answer']);
if ($c === false ){
 $wrong[] = $_SESSION['quiz']['three']['question'];
}else{
 $score++;
}

//check answer 4
$d= stripos($ans04, $_SESSION['quiz']['four']['answer']);
if ($d === false ){
$wrong[] = $_SESSION['quiz']['four']['question'];
}else{
$score++;
}
//check answer 5
$e= stripos($ans05, $_SESSION['quiz']['five']['answer']);
if ($e === false ){
 $wrong[] = $_SESSION['quiz']['five']['question'];
}else{
 $score++;
}
//check answer 6
$f= stripos($ans06, $_SESSION['quiz']['six']['answer']);
if ($f === false ){
 $wrong[] = $_SESSION['quiz']['six']['question'];
}else{
 $score++;
}

//check answer 7
$g= stripos($ans07, $_SESSION['quiz']['seven']['answer']);
if ($g === false ){
$wrong[] = $_SESSION['quiz']['seven']['question'];
}else{
 $score++;
}

//check answer 8
$h= stripos($ans08, $_SESSION['quiz']['eight']['answer']);
if ($h === false ){
$wrong[] = $_SESSION['quiz']['eight']['question'];
}else{
  $score++;
}

//check answer 9
$j= stripos($ans09, $_SESSION['quiz']['nine']['answer']);
if ($j === false ){
$wrong[] = $_SESSION['quiz']['nine']['question'];
}else{
 $score++;
}

//check answer 10
$k= stripos($ans10, $_SESSION['quiz']['ten']['answer']);
if ($k === false ){
$wrong[] = $_SESSION['quiz']['ten']['question'];
}else{
 $score++;
}

$total_score = $score * 10;
$msg;


if($total_score >= 60){
  $msg = "<h2>Good news, you PASSED! Your score is: </h2><h2 style=\"color:blue;\">$total_score%. </h2> ";
}
else if ($total_score < 60){
  $msg = "<h2>Sorry you failed, try again! Your score is: </h2><h2 style=\"color:red;\">$total_score%. </h2>";
}
$study;
if ($total_score == 90){
  $study = "You got the following question wrong:<hr>";
}else if ($total_score <= 80){
  $study ="You got the following questions wrong:<hr>";
}else{
  $study = "";
}

  function stamp(){
    
      echo '<h3>Submitted on: '.date('m/d/Y \a\t h:i a'); 
  }

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width">
  
  <title>USCIS Practice Test</title>
  <link rel="stylesheet" type="text/css" href="main.css"> 
</head>
<body>
<main>
     <h1> US Naturalization Practice Test</h1>
   
     <p><?php echo "$msg"?></p>
     <h2><?php echo $study ?></h2>
  
  <?php  
   for ($i = 0; $i <= count($wrong); $i++)
   {
    echo '<p>'.$wrong[$i]; 
   } ?>       
 <hr> 
  <?php stamp(); ?><br><br>
  
  
  <a href="index.html"> <button name="new" id="new" class="submit" > Try again!</button></a>

</main>  
</body>
</html>