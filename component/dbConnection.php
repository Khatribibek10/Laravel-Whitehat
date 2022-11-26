<?php
// config files
function OpenConn()
{
    // $conn= mysqli_connect|('localhost' 'whitehat','root','');
    $conn = new PDO('mysql:host=localhost;dbname=whitehat;', 'root', '') or die("Connection Failed: %s\n" . $conn->error);
    return $conn;
}

function CloseConn($conn)
{
    $conn->close();
}
