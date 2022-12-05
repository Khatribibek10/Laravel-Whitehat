<?php
include '../../component/dbConnection.php';
$conn = OpenConn();
$menu_id = $_GET['id'];

//delete photo on folder
$sql_menu = "SELECT * FROM menu WHERE id = '$menu_id'";
$stmt_menu = $conn->prepare($sql_menu);
$stmt_menu->execute();
$row = $stmt_menu->fetch(PDO::FETCH_ASSOC);

unlink("../../upload/menu/" . $row['image']);

$sql_Delete = "DELETE FROM menu WHERE id = '$menu_id'";
$stmt_Delete = $conn->prepare($sql_Delete);
$stmt_Delete->execute();

if ($stmt_Delete) {
    header("Location: ../viewMenu.php?delete");
} else {
    $e->message();
}