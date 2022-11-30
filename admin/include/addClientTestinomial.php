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

    //testomonial form details
    $client_name = $_POST['client_name'];
    $client_degisnation = $_POST['client_degisnation'];
    $client_say = $_POST['client_say'];


    if (empty($client_name) || empty($client_name) || empty($client_say)) {
        echo "<script> alert('Field cannot be empty');document.location='../addClientTestinomialForm.php';</script>";
    } elseif (!in_array($imgExt, $valid_extensions)) {
        echo "<script> alert('Only jpg,png,jpeg image allowed');document.location='../addClientTestinomialForm.php';</script>";
    } else {

        //move uploaded images to local drive
        move_uploaded_file($tmp_dir, $upload_dir . $client_image);


        //insert into database
        $sql = "INSERT INTO client_testinomials(client_name, client_image, client_degisnation,client_say) VALUES ('$client_name','$client_image','$client_degisnation','$client_say')";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        if ($stmt) {
            header("Location: ../viewClientTestinomial.php?success");

        }
    }


}



?>