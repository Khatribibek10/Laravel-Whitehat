<?php

//index.php

//Include Configuration File
include('config.php');
error_reporting(0);
$access_token_from_cookie = $_COOKIE['access_token'];
if(isset($access_token_from_cookie)){
  header('Location: home.php');
}else{
  if(isset($_GET["code"])){
 $token = $google_client->fetchAccessTokenWithAuthCode($_GET["code"]);
//  if(!isset($token['error']))
//  {
 
  $google_client->setAccessToken($token['access_token']);

  //$_SESSION['access_token'] = $token['access_token'];
  $access_token = $token['access_token'];
  setcookie("access_token", $access_token, time() + (86400 * 30), "/");

  $google_service = new Google_Service_Oauth2($google_client);
 
  $data = $google_service->userinfo->get();
  $name = $data['given_name'];
  setcookie("cookie_name", $name, time() + (86400 * 30), "/");
  $email = $data['email'];
  setcookie("cookie_email", $email, time() + (86400 * 30), "/");

  //echo $name;
  //echo $email;
  $conn = new PDO('mysql:host=localhost;dbname=whitehat;', 'root', '') or die("Connection Failed: %s\n" . $conn->error);
  $sql_check_email = "SELECT count(*) FROM google_user WHERE google_email = '$email'";
    $stmt_check_email = $conn->prepare($sql_check_email);
    $stmt_check_email->execute();
    $total_email = $stmt_check_email->fetchColumn();
    if($total_email < 1){
    $sql= "INSERT INTO google_user(fullname,google_email) VALUES ('$name','$email')";
    $stmt_google = $conn->prepare($sql);
    $stmt_google ->execute();
    if($stmt_google){
      header('Location: home.php?success');
  }else{
    header('Location: home.php?success');
  }
}else{
  header('Location: home.php');
}
}else{
  echo '<div align="center"><a href="'.$google_client->createAuthUrl().'"<button> Login with Google </button></a></div>';
}
}


//$_SESSION['id'] = $data['id'];
 
  // if(!empty($data['given_name']))
  // {
  //   $name = $data['given_name'];
  // //  $_SESSION['user_first_name'] = $data['given_name'];
  // //setcookie("cookie_name", $data['given_name']);
  // setcookie("cookie_name", $name, time() + (86400 * 30), "/");
  // }


  // if(!empty($data['email']))
  // {
  // //  $_SESSION['user_email_address'] = $data['email'];
  // $email = $data['email'];
  // //setcookie("cookie_email", $data['email']);
  // setcookie("cookie_email", $email, time() + (86400 * 30), "/");
  // }
 //}
// }


// if(!isset($_COOKIE['access_token']))
// {
// $authUrl = $google_client->createAuthUrl();
//  $login_button = filter_var($authUrl, FILTER_SANITIZE_URL);
// }

?>
