<?php

  function add($a, $b){
    echo $a+$b;
  }

  //add(12,8);

  function sub($a, $b){
    return $a-$b;
  }

  //echo sub(9,1);


  $multi = function ($a, $b){
    return $a*$b;

  };
    
  //echo $multi(4,3);
    
  $div = fn($a, $b)=> $a/$b;

  echo $div(12,3);

  // 

?>