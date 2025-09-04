<?php
include 'code.php';
$lifetime = 60 * 30;    // 30 min in seconds
session_set_cookie_params($lifetime, '/');
session_start();

$number = array();

  for ($i = 1; $i <= 10; $i++)
  {
    $number[] = mt_rand(1,100);
  }

// 10 Random Questions

$question01 = $questions[$number[0]];
$question02 = $questions[$number[1]];
$question03 = $questions[$number[2]];
$question04 = $questions[$number[3]];
$question05 = $questions[$number[4]];
$question06 = $questions[$number[5]];
$question07 = $questions[$number[6]];
$question08 = $questions[$number[7]];
$question09 = $questions[$number[8]];
$question10 = $questions[$number[9]];

   // Answers for the 10 random questions


$answer01 =$answers[$number[0]];
$answer02 =$answers[$number[1]];
$answer03 =$answers[$number[2]];
$answer04 =$answers[$number[3]];
$answer05 =$answers[$number[4]];
$answer06 =$answers[$number[5]];
$answer07 =$answers[$number[6]];
$answer08 =$answers[$number[7]];
$answer09 =$answers[$number[8]];
$answer10 =$answers[$number[9]];


// Get the user's 10 answers

$_SESSION['quiz']['one']['question'] = "1) $question01";
$_SESSION['quiz']['one']['answer'] = $answer01;
//$_SESSION['quiz']['one']['users_a'] = $ans01;

$_SESSION['quiz']['two']['question'] = "2) $question02";
$_SESSION['quiz']['two']['answer'] = $answer02;
//$_SESSION['quiz']['two']['users_a'] = $ans02;

$_SESSION['quiz']['three']['question'] = "3) $question03";
$_SESSION['quiz']['three']['answer'] = $answer03;
//$_SESSION['quiz']['three']['users_a'] = $ans03;

$_SESSION['quiz']['four']['question'] = "4) $question04";
$_SESSION['quiz']['four']['answer'] = $answer04;
//$_SESSION['quiz']['four']['users_a'] = $ans04;

$_SESSION['quiz']['five']['question'] = "5) $question05";
$_SESSION['quiz']['five']['answer'] = $answer05;
//$_SESSION['quiz']['five']['users_a'] = $ans05;

$_SESSION['quiz']['six']['question'] =  "6) $question06";
$_SESSION['quiz']['six']['answer'] = $answer06;
//$_SESSION['quiz']['six']['users_a'] = $ans06;

$_SESSION['quiz']['seven']['question'] = "7) $question07";
$_SESSION['quiz']['seven']['answer'] = $answer07;
//$_SESSION['quiz']['seven']['users_a'] = $ans07;

$_SESSION['quiz']['eight']['question'] =  "8) $question08";
$_SESSION['quiz']['eight']['answer'] = $answer08;
//$_SESSION['quiz']['eight']['users_a'] = $ans08;

$_SESSION['quiz']['nine']['question'] =  "9) $question09";
$_SESSION['quiz']['nine']['answer'] = $answer09;
//$_SESSION['quiz']['nine']['users_a'] = $ans09;

$_SESSION['quiz']['ten']['question'] =  "10) $question10";
$_SESSION['quiz']['ten']['answer'] = $answer10;
//$_SESSION['quiz']['ten']['users_a'] = $ans10;   

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width">
  
  <title>Practice Test</title>
  <link rel="stylesheet" type="text/css" href="main.css">
  
</head>
<body>
  <main>
      <h1> US Naturalization Practice Test</h1>
     
      <div class="questions">
      
   
          <form action="results.php" method="post" > 
            
           <input type="hidden" name="results" value="Show_results">

            <!-- Question 1 -->
        
          <label> <?php  echo $_SESSION['quiz']['one']['question'];?></label><br>
          <label for="question-1" id="Answer">Answer:</label>  
          <input type="text" name="ans01"  value="<?php echo htmlspecialchars($ans01);?>"><br><br> 
         
            <!-- Question 2 -->
   
           <label><?php echo $_SESSION['quiz']['two']['question']; ?></label><br>
           <label for="question-2" id="Answer">Answer:</label>
           <input type="text" name="ans02" value="<?php echo htmlspecialchars($ans02);?>"><br><br> 
       
            <!-- Question 3 -->
        
            <label><?php echo $_SESSION['quiz']['three']['question']; ?></label><br>
            <label for="question-3" id="Answer">Answer:</label>
            <input type="text" name="ans03" value="<?php echo htmlspecialchars($ans03);?>" ><br><br> 
            
            <!-- Question 4 -->
      
            <label><?php echo $_SESSION['quiz']['four']['question']; ?></label><br>
            <label for="question-4" id="Answer">Answer:</label>
            <input type="text" name="ans04"   value="<?php echo htmlspecialchars($ans04);?>" ><br><br> 
   
           <!-- Question 5 -->
         
           <label><?php echo $_SESSION['quiz']['five']['question'];?></label><br>
            <label for="question-5" id="Answer">Answer:</label>
           <input type="text" name="ans05"  value="<?php echo htmlspecialchars($ans05);?>"><br><br> 
        
           <!-- Question 6 -->
          
           <label><?php echo $_SESSION['quiz']['six']['question'];?></label><br>
            <label for="question-6" id="Answer">Answer:</label>
           <input type="text" name="ans06"  value="<?php echo htmlspecialchars($ans06);?>" ><br><br> 
    
            <!-- Question 7 -->
          
            <label><?php echo $_SESSION['quiz']['seven']['question']; ?></label><br>
            <label for="question-7" id="Answer">Answer:</label>
            <input type="text" name="ans07" value="<?php echo htmlspecialchars($ans07); ?>"</inpu><br><br> 
            
            <!-- Question 8 -->
           
            <label><?php echo $_SESSION['quiz']['eight']['question'];?></label><br>
            <label for="question-8" id="Answer">Answer:</label>
            <input type="text" name="ans08" value="<?php echo  htmlspecialchars($ans08);?>" ><br><br> 
          
           <!-- Question 9 -->
        
            <label><?php echo $_SESSION['quiz']['nine']['question']; ?></label><br>
            <label for="question-9" id="Answer">Answer:</label>
            <input type="text" name="ans09"  value="<?php echo  htmlspecialchars($_SESSION['quiz']['nine']['users_a']);?>" ><br><br> 
         
            <!-- Question 10 -->      
           
            <label><?php echo $_SESSION['quiz']['ten']['question'];?></label><br>
            <label for="question-10" id="Answer">Answer:</label>
            <input type="text" name="ans10"  value="<?php echo htmlspecialchars($ans10);?>" ><br><br> 
           
            <input type="submit" name="action" value="Submit" class="submit">  
       
            </form>
        
          </div>
  </main>
  
</body>
</html>