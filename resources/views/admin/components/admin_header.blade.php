<?php
session_start();
$session_user_id = $_SESSION['ID'];
if($session_user_id != Null){
include '../component/dbConnection.php';
$conn = OpenConn();



?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="./{{ asset('admin_css') }}/admin.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"
        integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <section class="header">
        <div class="logo">
            <i class="fa-solid fa-bars menu" style="font-size: 1.5rem"></i>
            <h2> 
                <img src="../{{ asset('admin_assets/') }}images/whevents and photography.png" alt="" width="150px" height="100%"
                    class="p-3 mt-2"> </h2>
        </div>
        <?php
        $sql_admin = "SELECT * FROM admin where id = '$session_user_id'";
        $stmt_admin = $conn->prepare($sql_admin);
        $stmt_admin->execute();
        while ($row = $stmt_admin->fetch(PDO::FETCH_ASSOC)) {


        ?>
        <div class="profile">
            <img src="../upload/admin/<?php echo $row['image']; ?>" alt="Profile" class="img-user">
        </div>

        <!-- <h3 class="user_name">
            <?php //echo $row['fullname']; ?>
        </h3> -->
        <?php } ?>
        </div>
    </section>
        <?php }else{
            header('Location: ../admin_login.php');
        } ?>

    