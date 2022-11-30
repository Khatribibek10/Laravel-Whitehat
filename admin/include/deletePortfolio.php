<?php
include '../../component/dbConnection.php';
$conn = OpenConn();
$portfolio_id = $_GET['id'];

//delete photo on folder
$sql_portfolio = "SELECT * FROM portfolio WHERE id = '$portfolio_id'";
$stmt_portfolio = $conn->prepare($sql_portfolio);
$stmt_portfolio->execute();
$row = $stmt_portfolio->fetch(PDO::FETCH_ASSOC);

unlink("../../upload/portfolio/" . $row['portfolio_logo']);

$sql_Delete = "DELETE FROM portfolio WHERE id = '$portfolio_id'";
$stmt_Delete = $conn->prepare($sql_Delete);
$stmt_Delete->execute();

if ($stmt_Delete) {
    header("Location: ../viewPortfolio.php?delete");
} else {
    $e->message();
}