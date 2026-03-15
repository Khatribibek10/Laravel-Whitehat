<?php
//logout.php  
session_start();

//Session destroyed
session_destroy();

//Navigate to login page


header("Location:admin_login.php");
?>