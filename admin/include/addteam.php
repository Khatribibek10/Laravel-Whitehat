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
    $fullname = $_POST['name'];
    $degisnation = $_POST['degisnation'];
    $joined_date = $_POST['joined_date'];
    $facebooklink = $_POST['facebooklinks'];
    $twitterlink = $_POST['twitterlink'];
    $instagramlink = $_POST['instagramlink'];
    $linkdinlink = $_POST['linkdinlink'];
    //$vkey = md5(time() . $username);


    
    if (empty($fullname) || empty($degisnation) || empty($joined_date)) {
        echo "<script> alert('Field cannot be empty');document.location='../addteam.php';</script>";
    } elseif (!in_array($imgExt, $valid_extensions)) {
        echo "<script> alert('Only jpg,png,jpeg image allowed');document.location='../addteam.php';</script>";
    } else {

        //move uploaded images to local drive
        move_uploaded_file($tmp_dir, $upload_dir . $picProfile);


        //insert into database
        $sql = "INSERT INTO team_members(name,image,degisnation,joined_date,facebook_link, twitter_link, instagram_link, linkdin_link) VALUES ('$fullname','$picProfile','$degisnation','$joined_date','$facebooklink','$twitterlink','$instagramlink','$linkdinlink')";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        if ($stmt) {
            header("Location: ../viewTeam.php?success");

        }
    }


}



?>