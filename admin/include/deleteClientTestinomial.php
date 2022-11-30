<?php


include '../../component/dbConnection.php';
$conn = OpenConn();
$client_id = $_GET['id'];

$sql_client = "SELECT * FROM client_testinomials WHERE id = '$client_id'";
$stmt_client = $conn->prepare($sql_client);
$stmt_client->execute();
$row = $stmt_client->fetch(PDO::FETCH_ASSOC);

unlink("../../upload/client/" . $row['client_image']);

$sql_Delete = "DELETE FROM client_testinomials WHERE id = '$client_id'";
$stmt_Delete = $conn->prepare($sql_Delete);
$stmt_Delete->execute();


if ($stmt_Delete) {
    header("Location: ../viewClientTestinomial.php?delete");
} else {
    $e->getMessage();
}
?>