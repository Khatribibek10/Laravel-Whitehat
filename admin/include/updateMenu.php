<?php
include '../../component/dbConnection.php';
$conn = OpenConn();

if (isset($_POST['submit'])) {

    //form details
    $menu_id = $_POST['id'];
    $menuTitle = $_POST['menuTitle'];
    $urlPath = $_POST['urlPath'];


    $sql_menu = "SELECT * FROM menu WHERE id = '$menu_id'";
    $stmt_menu = $conn->prepare($sql_menu);
    $stmt_menu->execute();
    $row = $stmt_menu->fetch(PDO::FETCH_ASSOC);

    if (empty($menuTitle) || empty($urlPath)) {
        echo "<script> alert('Field cannot be empty');document.location='../editMenuForm.php';</script>";
    } else {
        //insert into database
        $sql = "UPDATE menu SET title = '$menuTitle', url = '$urlPath'  WHERE id = '$menu_id' ";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        if ($stmt) {
            header("Location: ../viewMenu.php?update");

        }
    }


}



?>