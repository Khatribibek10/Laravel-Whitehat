<?php
//Database Connection

include '../../component/dbConnection.php';
$conn = OpenConn();
session_start();
//echo "Connected";

//Once login button is clicked on form
if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    //Checking database
    $query = "SELECT * FROM admin WHERE username = '$username'";
    $statement = $conn->prepare($query);
    $statement->execute();
    $result = $statement->fetch(PDO::FETCH_ASSOC);

    $dbPass = $result['password'];
    //Checking whether username and password is empty or not!
    if (!empty($username) || !empty($password)) {

        //checking whether password match with database
        if ($dbPass == $password) {
            $_SESSION['ID'] = $result['id'];
            $_SESSION['NAME'] = $result['username'];
            $_SESSION['PASSWORD'] = $result['password'];
            $msg = 'Welcome';

            header("Location: ../adminDashboard.php");

        } else {
            // echo "<script>alert('Incorrect Password');document.location='../admin_login.php';</script>";
            header("Location: ../admin_login.php?login_error");
            die();
        }
    }
}