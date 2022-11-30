<html>
 <head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>PHP Login using Google Account</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">


  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>


  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
 
 </head>
 <body>
  <div class="container">
   <br />
   <h2 align="center">PHP Login using Google Account</h2>
   <br />
   <div class="panel panel-default">
   <?php
      echo '<div class="panel-heading">Welcome User</div><div class="panel-body">';
     $fullName = $_COOKIE['cookie_name'];
     $email = $_COOKIE['cookie_email'];
    // $sql_check_email = "SELECT count(*) FROM google_user WHERE google_email = '$email'";
    // $stmt_check_email = $conn->prepare($sql_check_email);
    // $stmt_check_email->execute();
    // $total_email = $stmt_check_email->fetchColumn();
    // if($total_email < 1){
    //   $sql= "INSERT INTO google_user(fullname,google_email) VALUES ('$fullName','$email')";
    //   $stmt_google = $conn->prepare($sql);
    //   $stmt_google ->execute();
    //   if($stmt_google){
    //       echo 'Success';}

  //   }else{
  //     echo '<h3><b>Name :</b> '.$_COOKIE['cookie_name'].'</h3>';
  //     echo '<h3><b>Email :</b> '.$_COOKIE['cookie_email'].'</h3>';
       echo '<h3><a href="logout.php">Logout</h3></div>';
  //       }
    

  //     }
  // }else
  //  {
   //echo '<div align="center"><a href="'.$login_button.'"<button> Login with Google </button></a></div>';
    
//header('Location:redirect.php');
   //}

   ?>
   </div>
  </div>
 </body>
</html>