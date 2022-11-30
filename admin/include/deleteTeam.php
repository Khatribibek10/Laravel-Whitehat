<?php
include '../../component/dbConnection.php';
$conn = OpenConn();
$teamId = $_GET['id'];
//delete photo on folder
$sql_member = "SELECT * FROM team_members WHERE id = '$teamId'";
$stmt_member = $conn->prepare($sql_member);
$stmt_member->execute();
$row_user = $stmt_member->fetch(PDO::FETCH_ASSOC);

unlink("../../upload/team/" . $row_user['image']);

$sql_Delete = "DELETE FROM team_members WHERE id = '$teamId'";
$stmt_Delete = $conn->prepare($sql_Delete);
$stmt_Delete->execute();

if ($stmt_Delete) {
    header("Location: ../viewTeam.php?delete");
} else {
    // $e->message();
}