<?php

//logout.php

//include('config.php');

//Reset OAuth access token
//$google_client->revokeToken();

//Destroy entire session data.
setcookie("cookie_email","" , time() - 1, "/");
setcookie("cookie_name", "", time() - 1, "/");
setcookie("access_token", "", time() - 1, "/");

unset($_COOKIE["cookie_name"]);
unset($_COOKIE["cookie_email"]);
unset($_COOKIE["access_token"]);

//redirect page to index.php
header('location:index.php');

?>