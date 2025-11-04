<?php
  $string= "Hello World";

  // get the length 
  echo strlen($string);

  // get the letter position
  echo strpos($string,'o');

  //get the letter position fro reverse side
  echo strrpos($string,'o');

  // Reverse the string
  echo strrev($string);

  // Convert all the lettter to lowercase
  echo strtolower($string);


  // Convert all the letter to uppercase
  echo strtoupper($string);


  // Upper the first character of the each word
  echo ucwords($string);

  // Replace string
  echo str_replace("World","Everyone", $string);

  // Return portion of a string specified by the offset and length
  echo substr($string, 0,3);
  echo substr($string,4); // remove from 0 to give lenght


  if(str_starts_with($string, "Hello")){
    echo " Correct";
  }


  if(str_ends_with($string, "ld")){
    echo " correct<br>";
  }

  // show the html or script 

  $script= "<script> alert('Hi, How are you')</script>";
  echo htmlspecialchars( $script);
?>