<?php
include '../../component/dbConnection.php';
$conn = OpenConn();
$project_id = $_GET['id'];

$sql_update = "UPDATE project set project_status = 'completed' WHERE id = '$project_id'";
$stmt_update = $conn->prepare($sql_update);
$stmt_update->execute();

if ($stmt_update) {
    header("Location: ../viewProject.php?update");
} else {
    header("Location: ../viewProject.php?error");
   
}