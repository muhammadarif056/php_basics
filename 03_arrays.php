<?php


// --simple array

$numbers=[1,4,6,90];

$animals=array(["Cat","Dog", "Cow"]);

//print_r($animals);


// --Associative array

$fruits=[
  1=> "apple",
  3 =>"mango",
  5=> "orange",
  2=> "watermelon"
];

 //echo $fruits[5];
 
 $hex=[
  "blue"=>"#00f",
  "green"=> "#0f0",
  "red"=> "#f00",
 ];

 //echo $hex["blue"];



 // --- Multidimensional array

 $persons=[
    [
        "first_name"=> "Ahmad",
        "last_name"=> "Khan",
        "email"=>"ahmad@gmail.com",
    ],
    [
        "first_name"=> "Bashir",
        "last_name"=> "Ahmad",
        "email"=>"bashir@gmail.com",
    ],
    [
        "first_name"=> "Anwar",
        "last_name"=> "Khan",
        "email"=>"anwar@gmail.com",
    ],
];

 //echo $persons[1]["email"];
 var_dump(json_encode( $persons));
?>