<?php
include '../../component/dbConnection.php';
$conn = OpenConn();

if (isset($_POST['submit'])) {

    //profile Images files
    $images = $_FILES["memberProfile"]["name"];
    $tmp_dir = $_FILES['memberProfile']['tmp_name'];
    $imageSize = $_FILES['memberProfile']['size'];

    $upload_dir = '../../upload/team/';
    $imgExt = strtolower(pathinfo($images, PATHINFO_EXTENSION));
    $valid_extensions = array('jpeg', 'jpg', 'png');
    $picProfile = rand(1000, 1000000) . "." . $imgExt;




    //user details
    $member_id = $_POST['id'];
    $fullname = $_POST['name'];
    $degisnation = $_POST['degisnation'];
    $joined_date = $_POST['joined_date'];
    $facebooklink = $_POST['facebooklinks'];
    $twitterlink = $_POST['twitterlink'];
    $instagramlink = $_POST['instagramlink'];
    $linkdinlink = $_POST['linkdinlink'];
    //$vkey = md5(time() . $username);

    //delete image in team folder
    $sql_member = "SELECT * FROM team_members WHERE id = '$member_id'";
    $stmt_member = $conn->prepare($sql_member);
    $stmt_member->execute();
    $row_user = $stmt_member->fetch(PDO::FETCH_ASSOC);

    unlink("../../upload/team/" . $row_user['image']);

    if (empty($fullname) || empty($degisnation) || empty($joined_date)) {
        echo "<script> alert('Field cannot be empty');document.location='../addteam.php';</script>";
    } elseif (!in_array($imgExt, $valid_extensions)) {
        echo "<script> alert('Only jpg,png,jpeg image allowed');document.location='../addteam.php';</script>";
    } else {

        //move uploaded images to local drive
        move_uploaded_file($tmp_dir, $upload_dir . $picProfile);


        //insert into database

        $sql = "UPDATE team_members SET name = '$fullname', image = '$picProfile', degisnation = '$degisnation', joined_date='$joined_date', facebook_link='$facebooklink', twitter_link='$twitterlink', instagram_link='$instagramlink', linkdin_link='$linkdinlink'  WHERE id = '$member_id' ";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        if ($stmt) {
            header("Location: ../viewTeam.php?update");

        }
    }


}



?>