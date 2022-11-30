<?php
include '../../component/dbConnection.php';
$conn = OpenConn();
$menu_id = $_GET['id'];

$sql_Delete = "DELETE FROM menu WHERE id = '$menu_id'";
$stmt_Delete = $conn->prepare($sql_Delete);
$stmt_Delete->execute();

if ($stmt_Delete) {
    header("Location: ../viewMenu.php?delete");
} else {
    $e->message();
}