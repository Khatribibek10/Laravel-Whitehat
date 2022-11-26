<?php
include 'component/dbConnection.php';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php

    if ($_GET['page'] == NULL) {
        error_reporting(0);
    } else {
        $title = $_GET['page'];
    ?>
        <title><?php echo $title; ?></title><?php } ?>

    <!--external css-->
    <link rel="stylesheet" href="css/banner.css">
    <link rel="stylesheet" href="css/short-Banner.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/about.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/client.css">
    <link rel="stylesheet" href="css/project.css">
    <link rel="stylesheet" href="css/happyclient.css">
    <link rel="stylesheet" href="css/line.css">
    <link rel="stylesheet" href="css/team-section.css">
    <link rel="stylesheet" href="css/whyus-section.css">

    <link rel="stylesheet" href="css/pages/aboutpage.css">
    <link rel="stylesheet" href="css/pages/projectDetail.css">
    <link rel="stylesheet" href="css/pages/contactpage.css">
    <link rel="stylesheet" href="css/pages/service.css">
    <!--external css-->

    <!--bootstrap-cdn-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <!--bootstrap-cdn-->

    <!--Swiper CDN-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
    <!--Swiper CDN End-->

    <!--bootstrap-icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
    <!--bootstrap-icons-->

    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
    <!-- FontAwesome CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <nav>
        <input id="nav-toggle" type="checkbox">
        <div class="logo"><img src="assets/images/whevents and photography.png" alt="" width="220px"></div>
        <ul class="links">
            <?php
            $conn = OpenConn();
            $result = $conn->prepare("SELECT * FROM menu");
            $result->execute();
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            ?>
                <li><a href="<?php echo $row['url']; ?>?page=<?php echo $row['title']; ?>">
                        <?php echo $row['title']; ?>
                    </a></li>
            <?php } ?>
        </ul>
        <label for="nav-toggle" class="icon-burger">
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
        </label>
    </nav>