<?php

/* ----------------------PHP Data Types -------------*/
/*
 -- String:    Series of character surrounded by quotes
 -- Integer:   whole numbers
 -- Float:     Decimal numbers
 -- Boolean    true or false
 -- Array      hold more than one value
 -- Object     A class (OOPs)
 -- Null       Empty variable
 -- Resource   Special variable that hold resource  

 */
   $name= "Ahmad";
   $age = 31;
   $marks= 82.7;
   $pass = true;
   $subjects=["English", "Maths"," Biology", "Computer"];
 

   echo $name. ' obtained '. $marks .' marks'; // concatination
   

   /*-------------------- Constant in php -----------------*/

   define ("HOST", "localhost");
   define ("DB","users");
   define ("username","root");
   define("password","");

   echo "<br>".HOST;

?>