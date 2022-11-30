<?php
//logout.php  
session_start();

//Session destroyed
session_destroy();

//Navigate to login page
// echo "<script>alert('You have logout!');document.location='admin_login.php';</script>";

header("Location:../admin_login.php");
?>