<?php
include '../../component/dbConnection.php';
$conn = OpenConn();

if (isset($_POST['submit'])) {

    //profile Images files
    $images = $_FILES["portfolioLogo"]["name"];
    $tmp_dir = $_FILES['portfolioLogo']['tmp_name'];
    $imageSize = $_FILES['portfolioLogo']['size'];

    $upload_dir = '../../upload/portfolio/';
    $imgExt = strtolower(pathinfo($images, PATHINFO_EXTENSION));
    $valid_extensions = array('jpeg', 'jpg', 'png');
    $picProfile = rand(1000, 1000000) . "." . $imgExt;




    //user details
    $portfolio_name = $_POST['portfolio_name'];
    
   
    if (empty($portfolio_name) ){
        echo "<script> alert('Field cannot be empty');document.location='../addPortfolioForm.php';</script>";
    } elseif (!in_array($imgExt, $valid_extensions)) {
        echo "<script> alert('Only jpg,png,jpeg image allowed');document.location='../addPortfolioForm.php';</script>";
    } else {

        //move uploaded images to local drive
        move_uploaded_file($tmp_dir, $upload_dir . $picProfile);


        //insert into database
        $sql = "INSERT INTO portfolio(portfolio_name, portfolio_logo) VALUES ('$portfolio_name','$picProfile')";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        if ($stmt) {
            header("Location: ../viewPortfolio.php?success");

        }
    }


}



?>