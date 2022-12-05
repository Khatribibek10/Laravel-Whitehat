<?php
include '../../component/dbConnection.php';
$conn = OpenConn();
$project_id = $_GET['id'];
echo($project_id);

// //delete photo on folder
$sql_project = "SELECT * FROM project WHERE id = '$project_id'";
$stmt_project = $conn->prepare($sql_project);
$stmt_project->execute();
$row = $stmt_project->fetch(PDO::FETCH_ASSOC);

unlink("../../upload/project/" . $row['img_name']);

$sql_Delete = "DELETE FROM project WHERE id = '$project_id'";
$stmt_Delete = $conn->prepare($sql_Delete);
$stmt_Delete->execute();

if ($stmt_Delete) {
    header("Location: ../viewProject.php?delete");
} else {
    $e->message();
}