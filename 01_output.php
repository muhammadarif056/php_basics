<?php
  //  ************ there are differnt types of output to show on screen 

  //  # 1 simple
    echo "Hi, how are you";
echo "<br>";


 // # 2   give more info about variable 
    $x= 10;
    var_dump("Hi, How are you");
echo "<br>";
    var_dump($x);

echo "<br>";
 // #3  when we print array element then we use this
   $numbers=[1,3,4,60,8];
   print_r($numbers);


echo "<br>";
// #4  like in c lanuage
   printf("%s are %d years old", "Ahmad", 21);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><?="Php output lecture"?></h1>
</body>
</html>