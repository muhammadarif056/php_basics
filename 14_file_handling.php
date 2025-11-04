<?php
/*-----------------File handling ------------------*/

/*
  File handling is the ability to read and write files on the server.
  PHP has built in functions fro reading and writing files

*/


$file ='extras/user.txt';

if(file_exists($file)){
   // echo readfile($file); // it is flexable and give bytes at the end


   $handle=fopen($file,'r');
  $contents= fread($handle, filesize($file));
  fclose($handle);

  echo $contents;
} else{
    $handle =fopen($file, 'w');
    $contents= 'Walid'.'Ahmad'."Ali"."Sara".
    PHP_EOL . 'Rizwan';
    fwrite($handle,$contents);
    fclose($handle);
}
?>