<?php

/*---- for loop  ---*/

// for($x=1; $x<=10; $x++){
//     echo $x."<br>";
// }

/*  while loop */

// $x=1;

// while($x<=10){
//     echo $x."  ";
//     $x++;
// }


/*  Do while loop */

// $x =1;

//  do{
//     echo $x."  ";
//     $x++;
//  }while($x<5);

//  $posts=["first", "second", "third"];
 
//  foreach($posts as $key=> $post){
//     echo $key."  " .$post."      ";
//  }

$students=[
    "first_name" => "Ahmad",
    "second_name" => "Khan",
    "email"=>  "ahmad@gmail.com",
];

foreach($students as $key => $student){
    echo $key. ": ".$student."<br>";
}
?>