<?php
include '../../component/dbConnection.php';
$conn = OpenConn();

if (isset($_POST['submit'])) {
    //user details
    $menuTitle = $_POST['menuTitle'];
    $urlPath = $_POST['urlPath'];

    if (empty($menuTitle) || empty($urlPath)) {
        echo "<script> alert('Field cannot be empty');document.location='../addMenuForm.php';</script>";
    } else {
        //insert into database
        $sql = "INSERT INTO menu(title, url) VALUES ('$menuTitle','$urlPath')";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        if ($stmt) {
            header("Location: ../viewMenu.php?success");

        }else{
            header("Location: ../viewMenu.php?error");
        }

    }


}



?>