<?php
include '../../component/dbConnection.php';
$conn = OpenConn();

if (isset($_POST['submit'])) {

    //profile Images files
    $images = $_FILES["client_image"]["name"];
    $tmp_dir = $_FILES['client_image']['tmp_name'];
    $imageSize = $_FILES['client_image']['size'];

    $upload_dir = '../../upload/client/';
    $imgExt = strtolower(pathinfo($images, PATHINFO_EXTENSION));
    $valid_extensions = array('jpeg', 'jpg', 'png');
    $client_image = rand(1000, 1000000) . "." . $imgExt;




    //portfolio details
    $client_id = $_POST['id'];
    echo $client_id;
    $client_name = $_POST['client_name'];
    $client_degisnation = $_POST['client_degisnation'];
    $client_say = $_POST['client_say'];

    $sql_client = "SELECT * FROM client_testinomials WHERE id = '$client_id'";
    $stmt_client = $conn->prepare($sql_client);
    $stmt_client->execute();
    $row = $stmt_client->fetch(PDO::FETCH_ASSOC);

    unlink("../../upload/client/" . $row['client_image']);



    if (empty($client_name) || empty($client_degisnation) || empty($client_say)) {
        echo "<script> alert('Field cannot be empty');document.location='../editClienttestinomialForm.php';</script>";
    } elseif (!in_array($imgExt, $valid_extensions)) {
        echo "<script> alert('Only jpg,png,jpeg image allowed');document.location='../editClienttestinomialForm.php';</script>";
    } else {

        //move uploaded images to local drive
        move_uploaded_file($tmp_dir, $upload_dir . $client_image);


        //insert into database

        $sql = "UPDATE client_testinomials SET client_name = '$client_name', client_image = '$client_image', client_degisnation = '$client_degisnation' , client_say = '$client_say' WHERE id = '$client_id' ";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        if ($stmt) {
            header("Location: ../viewClientTestinomial.php?update");

        }
    }
}





?>