<?php

//
if(isset($_POST['submit'])){
echo $_POST['name'];
echo $_POST['age'];
}

?>
   <!-- current file -->
<a href="<?php echo $_SERVER['PHP_SELF'];?>">
Click
</a>

<form method="POST" action="<?php $_SERVER['PHP_SELF']?>">

<div>
<label for ="name" >Name: </label>
<input type="text" name="name" >
</div>
<div>
<label for ="age" >Age: </label>
<input type="number" name="age" >
</div>
 <input type="submit" value="Submit" name="submit">
</form>
