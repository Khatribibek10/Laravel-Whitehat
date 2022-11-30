<?php
include '../../component/dbConnection.php';
$conn = OpenConn();
session_start();
$session_user_id = $_SESSION['ID'];

$sql_check = "SELECT * FROM admin WHERE id = '$session_user_id'";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->execute();
$result = $stmt_check->fetch(PDO::FETCH_ASSOC);
$dbfullname = $result['fullname'];
$dbemail = $result['email'];
$dbcontact = $result['contact'];
$password = $result['password'];

if (isset($_POST['submit-Pass'])) {
    // $username = $_SESSION['NAME'];
    $oldPassword = md5($_POST['oldPassword']);
    $newPassword = $_POST['newPassword'];
    $confirmPassword = $_POST['conPassword'];


    //Validation
    if (empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {
        echo "<script> alert('Field are empty!');document.location='../adminSetting.php';</script>";
    } elseif (strlen($newPassword) < 8) {
        echo "<script> alert('Password too short. Minimun 8 digits required!');document.location='../adminSetting.php';</script>";
    } elseif ($oldPassword != $password) {
        echo "<script> alert('Old Password doesnot match!');document.location='../adminSetting.php';</script>";
    } elseif ($newPassword != $confirmPassword) {
        echo "<script> alert('Password doesnot match!');document.location='../adminSetting.php';</script>";
    } else {

        //Update Query
        $sql_changePass = "UPDATE admin SET password = md5('$newPassword') WHERE id = '$session_user_id'";
        $stmt_changePass = $conn->prepare($sql_changePass);
        $stmt_changePass->execute();

        echo "<script> alert('Password Changed!');document.location='../adminSetting.php';</script>";
        die();
    }
}

if (isset($_POST['submit-image'])) {
    //profile Images files
    $images = $_FILES["userProfile"]["name"];
    $tmp_dir = $_FILES['userProfile']['tmp_name'];
    $imageSize = $_FILES['userProfile']['size'];

    $upload_dir = '../../upload/admin/';
    $imgExt = strtolower(pathinfo($images, PATHINFO_EXTENSION));
    $valid_extensions = array('jpeg', 'jpg', 'png');
    $picProfile = rand(1000, 1000000) . "." . $imgExt;
    if (empty($images)) {
        echo "<script> alert('Nothing to Update');document.location='../adminSetting.php';</script>";
    } elseif (!in_array($imgExt, $valid_extensions)) {
        echo "<script> alert('Only png,jpg,jpeg document allowed');document.location='../adminSetting.php';</script>";
    } else {
        //delete photo in folder
        
        unlink("../../upload/admin/" . $result['image']);

        //move uploaded files to local drive
        move_uploaded_file($tmp_dir, $upload_dir . $picProfile);

        //insert into database
        $sql = "UPDATE admin SET image = '$picProfile' WHERE id = '$session_user_id'";
        $stmt = $conn->prepare($sql);
        $stmt->execute();


        echo "<script> alert('Profile Image Updated');document.location='../adminSetting.php';</script>";
    }
}


if (isset($_POST['submit'])) {


    //user details
    $fullname = $_POST['editFullname'];
    $contact = $_POST['editMobileno'];
    $email = $_POST['editEmail'];


    if ($fullname == $dbfullname && $contact == $dbcontact && $email == $dbemail) {
        echo "<script> alert('Nothing to Update');document.location='adminSetting.php';</script>";
    } elseif (!preg_match("/^[a-zA-z\s]*$/", $fullname)) {
        echo "<script> alert('Invalid name');document.location='adminSetting.php';</script>";
    } elseif (!preg_match("/^[0-9]*$/", $contact)) {
        echo "<script> alert('Invalid mobile number');document.location='adminSetting.php';</script>";
    } elseif (strlen($contact) != 10) {
        echo "<script> alert('Mobile number should be of 10 digits');document.location='adminSetting.php';</script>";
    } else {

        //insert into database
        $sql = "UPDATE admin SET fullname = '$fullname',contact = '$contact', email = '$email' WHERE id = '$session_user_id'";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        echo "<script> alert('Updated');document.location='../adminSetting.php';</script>";
        die();
    }
}