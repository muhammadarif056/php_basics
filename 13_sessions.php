<?php
// session is store in the server side

//
session_start();
if(isset($_POST['submit'])){
    $username= filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
    $password=filter_input(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS);


if($username=="ariff0" && $password=="123321"){
  //echo "correct";
  $_SESSION['username']= $username;
  //echo "sessions name   ".$_SESSION['username']. 'and '. $password;
  header('Location:/php_basics/extras/dashboard.php');
}else{
    echo "incorrect";
}

}

?>

<form method="POST" action="<?php echo htmlspecialchars( $_SERVER['PHP_SELF']);?>">

<div>
<label for ="username" >Username: </label>
<input type="text" name="username" >
</div>
<div>
<label for ="password" >Password </label>
<input type="text" name="password" >
</div>
 <input type="submit" value="Submit" name="submit">
</form>
