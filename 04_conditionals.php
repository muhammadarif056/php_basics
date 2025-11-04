<?php
/*
  
  <    less than
  >    greater than
  <=   less than or equal to
  >=   greater than or equal to
  ==   equal to
  ===  identical to
  !=   not equal to
  !==  not identical to

*/

// $age=17;


//  if($age>=18){
//   echo "You are old enough to vote";
//  }else{
//   echo "You are not old enough to vote";
//  }
  
// $t =date("H");

//   if($t<12){
//     echo "Good morning";
//   }elseif($t<17){
//     echo "Good afternoon";
//   }else{
//     echo "Good Evening";
//   }
 

   $students=["Khan", ];

  // if(!empty($students)){
  //   echo "Students are in the class";
  // }else{
  //   echo "There is no student in the class";
  // }

  $firstStudent= !empty($students) ? $students[0]: null;
  echo $firstStudent;

  $secondStudent= $students[1]?? null;
  var_dump( $secondStudent);
  
?>