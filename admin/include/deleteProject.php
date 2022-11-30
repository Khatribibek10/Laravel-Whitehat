<?php
include '../../component/dbConnection.php';
$conn = OpenConn();
$project_id = $_GET['id'];

$sql_Delete = "DELETE FROM project WHERE id = '$project_id'";
$stmt_Delete = $conn->prepare($sql_Delete);
$stmt_Delete->execute();

if ($stmt_Delete) {
    header("Location: ../viewProject.php?delete");
} else {
    $e->message();
}