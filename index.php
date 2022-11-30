<?php
//Include Configuration File
include('config.php');
include('component/dbConnection.php');
$conn=OpenConn();
error_reporting(0);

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
    echo '<div align="center"><a href="'.$google_client->createAuthUrl().'"<button> Login with Google </button></a></div>';  
  }
}else{
  echo '<div align="center"><a href="'.$google_client->createAuthUrl().'"<button> Login with Google </button></a></div>';  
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
      echo '<div align="center"><a href="'.$google_client->createAuthUrl().'"<button> Login with Google </button></a></div>';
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

      /* Setting Cookie */
      setcookie("access_token", $access_token, time() + (86400 * 30), "/");
      setcookie("cookie_name", $name, time() + (86400 * 30), "/");
      setcookie("cookie_email", $email, time() + (86400 * 30), "/");

      $access_token_from_cookie = $_COOKIE['access_token'];
      $email = $_COOKIE['cookie_email'];
      $name = $_COOKIE['cookie_name'];
      $sql= "INSERT INTO google_user(fullname,google_email) VALUES ('$name','$email')";
      $stmt_google = $conn->prepare($sql);
      $stmt_google ->execute();
      if($stmt_google){
        header('Location: projectpage.php?success');
      }else{
        echo '<div align="center"><a href="'.$google_client->createAuthUrl().'"<button> Login with Google </button></a></div>';
      }
  }else{
    echo '<div align="center"><a href="'.$google_client->createAuthUrl().'"<button> Login with Google </button></a></div>';  
  }
}else{
  echo '<div align="center"><a href="'.$google_client->createAuthUrl().'"<button> Login with Google </button></a></div>';  
}
}
?>
