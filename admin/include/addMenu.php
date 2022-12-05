<?php
include '../../component/dbConnection.php';
$conn = OpenConn();

if (isset($_POST['submit'])) {

    //profile Images files
    $images = $_FILES["image"]["name"];
    $tmp_dir = $_FILES['image']['tmp_name'];
    $imageSize = $_FILES['image']['size'];

    $upload_dir = '../../upload/menu/';
    $imgExt = strtolower(pathinfo($images, PATHINFO_EXTENSION));
    $valid_extensions = array('jpeg', 'jpg', 'png');
    $picProfile = rand(1000, 1000000) . "." . $imgExt;


    //user details
    $menuTitle = $_POST['menuTitle'];
    $urlPath = $_POST['urlPath'];

    if (empty($menuTitle) || empty($urlPath)) {
        echo "<script> alert('Field cannot be empty');document.location='../addMenuForm.php';</script>";
    } else {
        //insert into database
        $sql = "INSERT INTO menu(title, url, image) VALUES ('$menuTitle','$urlPath', '$picProfile')";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        if ($stmt) {
            move_uploaded_file($tmp_dir, $upload_dir . $picProfile);
            header("Location: ../viewMenu.php?success");


        } else {
            header("Location: ../viewMenu.php?error");
        }

    }


}



?>