<?php
$fruits= ["apple","orange","mango","water melon"];
 
  // get length
//   echo count($fruits);
  
//   // search in array

//   var_dump(in_array('orange', $fruits));


   // Add to array
   $fruits[]="grapes";
   array_push($fruits, "banana","pine apple");
   array_unshift ($fruits,"blueberry");  // add in start


   // Remove from array

   array_pop($fruits); // at the end
   array_shift($fruits); // at the begin 


    // splite array into 2 chunks

    $chunked_array= array_chunk($fruits,2);
    //print_r($chunked_array);


    // merge 
    $arr1= [1,2,4];
    $arr2=[6,7,3];

    $arr3=array_merge($arr1, $arr2);
    $arr4= [...$arr1, ...$arr2];

    //print_r($arr4);
 


     $a= ['green','red', 'yellow']; // use as key 
     $b=['water melon','orange','banana']; // value of the key

     $c= array_combine($a,$b);
     $key=array_keys($c);   // show the key index
    // print_r($key);
   

    $flipped= array_flip($c);  // the key is use as value 
    //print_r($flipped)


    $number= range(1,30);
    //print_r($number);


    //mapping of the array
    $newNumber= array_map(function($number){
    return "No: ${number}";
    }, $number);
   // print_r($newNumber);


   $evenNumber= array_filter($number, fn($number)=> $number % 2==0);


    print_r($evenNumber);
?>