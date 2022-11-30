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
    $portfolio_logo = rand(1000, 1000000) . "." . $imgExt;




    //portfolio details
    $portfolio_id = $_POST['id'];
    $portfolio_name = $_POST['portfolio_name'];

    //delete image in folder
    $sql_portfolio = "SELECT * FROM portfolio WHERE id = '$portfolio_id'";

    $stmt_portfolio = $conn->prepare($sql_portfolio);
    $stmt_portfolio->execute();
    $row = $stmt_portfolio->fetch(PDO::FETCH_ASSOC);



    unlink("../../upload/portfolio/" . $row['portfolio_logo']);


    if (empty($portfolio_name)) {
        echo "<script> alert('Field cannot be empty');document.location='../editPortfolioForm.php';</script>";
    } elseif (!in_array($imgExt, $valid_extensions)) {
        echo "<script> alert('Only jpg,png,jpeg image allowed');document.location='../editPortfolioForm.php';</script>";
    } else {

        //move uploaded images to local drive
        move_uploaded_file($tmp_dir, $upload_dir . $portfolio_logo);


        //insert into database

        $sql = "UPDATE portfolio SET portfolio_name = '$portfolio_name', portfolio_logo = '$portfolio_logo'  WHERE id = '$portfolio_id' ";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        if ($stmt) {
            header("Location: ../viewPortfolio.php?update");

        }
    }


}



?>