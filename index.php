<?php
//Include Configuration File
include('config.php');
include('component/dbConnection.php');
$conn=OpenConn();
error_reporting(0);
?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/projectLogin.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" >
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">

    <title>Popup</title>
  </head>
  <body>
<?php
$access_token_from_cookie = $_COOKIE['access_token'];
$email = $_COOKIE['cookie_email'];
$sql_check_email = "SELECT count(*) FROM google_user WHERE google_email = '$email'";
$stmt_check_email = $conn->prepare($sql_check_email);
$stmt_check_email->execute();
$total_email = $stmt_check_email->fetchColumn();

if(isset($access_token_from_cookie) &&  $total_email == 1){
  header('Location: projectpage.php');
}elseif(!isset($access_token_from_cookie) && $total_email == 1){
  if(isset($_GET["code"])){
    $token = $google_client->fetchAccessTokenWithAuthCode($_GET["code"]);
    if(!isset($token['error'])){
      $google_client->setAccessToken($token['access_token']);
      $access_token = $token['access_token'];

      $google_service = new Google_Service_Oauth2($google_client);

      $data = $google_service->userinfo->get();
      $name = $data['given_name'];
      $email = $data['email'];

      /* Setting Cookie */
      setcookie("access_token", $access_token, time() + (86400 * 30), "/");
      setcookie("cookie_name", $name, time() + (86400 * 30), "/");
      setcookie("cookie_email", $email, time() + (86400 * 30), "/");

      header('Location: projectpage.php');

  }else{
include 'projectLogin.php';

    //echo '<div align="center"><a href="projectLogin.php"><button> Login with Google </button></a></div>';  
  }
  }else{
    include 'projectLogin.php';

  //echo '<div align="center"><a href="'.$google_client->createAuthUrl().'"<button> Login with Google </button></a></div>';  
}
}elseif(isset($access_token_from_cookie) && $total_email < 1){
  $access_token_from_cookie = $_COOKIE['access_token'];
  $email = $_COOKIE['cookie_email'];
  $name = $_COOKIE['cookie_name'];
  $sql= "INSERT INTO google_user(fullname,google_email) VALUES ('$name','$email')";
    $stmt_google = $conn->prepare($sql);
    $stmt_google ->execute();
    if($stmt_google){
      header('Location: projectpage.php?success');
    }else{
      include 'projectLogin.php';
    }
}else{
  if(isset($_GET["code"])){
    $token = $google_client->fetchAccessTokenWithAuthCode($_GET["code"]);
    if(!isset($token['error'])){
      $google_client->setAccessToken($token['access_token']);
      $access_token = $token['access_token'];

      $google_service = new Google_Service_Oauth2($google_client);

      $data = $google_service->userinfo->get();
      $name = $data['given_name'];
      $email = $data['email'];
      echo $name;
      /* Setting Cookie */
      if(!empty($name)){
        setcookie("cookie_name", $name, time() + (86400 * 30), "/");
      }
      if(!empty($email)){
        setcookie("cookie_email", $email, time() + (86400 * 30), "/");
      }
      setcookie("access_token", $access_token, time() + (86400 * 30), "/");
      //setcookie("cookie_name", $name, time() + (86400 * 30), "/");
      
      $access_token_from_cookie = $_COOKIE['access_token'];
      if(!empty($email) && !empty($name)){
      $sql= "INSERT INTO google_user(fullname,google_email) VALUES ('$name','$email')";
      $stmt_google = $conn->prepare($sql);
      $stmt_google ->execute();
      if($stmt_google){
        header('Location:projectpage.php');
      }else{include 'projectLogin.php';
      }
    }else{
      echo 'error';
    }
      }else{include 'projectLogin.php';
  }
}else{include 'projectLogin.php';
  //echo '<div align="center"><a href="'.$google_client->createAuthUrl().'"<button> Login with Google </button></a></div>';  
}
}
?>
 <script src="js/projectLogin.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
</html>
