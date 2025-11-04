<?php

session_start();
 echo "hi".$_SESSION['username'];
if(isset($_SESSION['username'])){
    echo '<h1> Welcome '.$_SESSION['username']. '</h1>';
    echo '<a href=logout.php" >logout</a>';
} else{
    echo '<h1> Welcom Guest </h1>';
    echo '<a href="/php_basics/13_sessions.php" >Home</a>';

}

?>