<?php
include '../../component/dbConnection.php';
$conn = OpenConn();

if (isset($_POST['submit'])) {
    //form details
    $portfolio_id = $_POST['portfolio_id'];
    $project_title = $_POST['project_title'];
    $project_category = $_POST['project_category'];
    $project_link = $_POST['project_link'];
    $project_status = $_POST['project_status'];

    if (empty($portfolio_id) || empty($project_title) || empty($project_category) || empty($project_link) || empty($project_status)) {
        echo "<script> alert('Field cannot be empty');document.location='../addProjectForm.php';</script>";
    } else {
        //insert into database
        $sql = "INSERT INTO project(portfolio_id, project_title, project_category, project_link, project_status) VALUES ('$portfolio_id','$project_title','$project_category','$project_link','$project_status')";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        if ($stmt) {
            header("Location: ../viewProject.php?success");

        }
    }


}



?>