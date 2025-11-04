<?php
// cookies is store in the remote browser

setcookie('name',"Arif", time()+80);
$cookie= $_COOKIE['name'];


echo $cookie;
setcookie('name','',time()-80) 
?>