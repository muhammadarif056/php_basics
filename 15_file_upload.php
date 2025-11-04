<?php
if(isset($_POST['submit'])){

    /* ---------------Alowed these file -------------- */
    $allowed_ext = array('png','jpeg','jpg','gif');

    if($_FILES['upload']['name']){
       // print_r($_FILES);
       $file_name= $_FILES['upload']['name'];
       $file_size= $_FILES['upload']['size'];
       $file_tem= $_FILES['upload']['tmp_name'];
       $target_dir= "uploads/${file_name}";
      
       $file_ext= explode('.', $file_name);  // split the string on .
       $file_ext= strtolower(end($file_ext));

       if(in_array($file_ext, $allowed_ext)){
            if($file_size <= 1000000){
              move_uploaded_file($file_tem, $target_dir);
               $message ="<p style='color:green'> File uploaded</p>";
            }else{
                 $message ="<p style='color:red'> File is to large</p>";
            }
       }else{
         $message ="<p style='color:red'> Invalid file upload</p>";
       }

    }else{
        $message ="<p style='color:red'> Please choose a file</p>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

   <?php echo $message?? null; ?>
    <form action="<?php echo $_SERVER['PHP_SELF'];?>" 
    method="POST" enctype="multipart/form-data">
    <h4>Select image to upload</h4>
    
    <input type="file" name="upload">
    <br><br>
    <input type="submit", name ="submit" value="Submit">
    </form>
</body>
</html>