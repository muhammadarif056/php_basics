<?php
/*------------- Superglobals ------------*/

// Built in variable that are always available in alll scopes

/*
$_GET - Contains information about variable passed through a URL or a form
$_POST - Contains information about variable passed through a form
$COOKIE - Contains information about variable passed through a cookie.
$_SESSION - Contains information about variable passed through a session
$_SERVER - Contains information about the server environment.
$_ENV - Contains information about the environment variables
$_FILES - Contains information about files upload to the script.
$_REQUEST - Contains information about variables passed through the form or URL.


*/

//var_dump($_SERVER);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Global</title>
</head>
<body>

<ul>
<li>Host: <?= $_SERVER["HTTP_HOST"]?></li>
<li>Document Root: <?= $_SERVER["DOCUMENT_ROOT"]?></li>
<li>Server name: <?= $_SERVER["SERVER_NAME"]?></li>
<li>Server port: <?= $_SERVER["SERVER_PORT"]?></li>
<li>Current File Dir: <?= $_SERVER["PHP_SELF"]?></li>
<li>Request URI: <?= $_SERVER["REQUEST_URI"]?></li>
<li>Server software: <?= $_SERVER["SERVER_SOFTWARE"]?></li>
<li>Client Info: <?= $_SERVER["HTTP_USER_AGENT"]?></li>
<li>Remote address: <?= $_SERVER["REMOTE_ADDR"]?></li>
<li>Remote port <?= $_SERVER["REMOTE_PORT"]?></li>
</ul>
    
</body>
</html>