<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects</title>
    <link rel="stylesheet" href="css/pages/projectDetail.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/happyclient.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/line.css">
    <link rel="stylesheet" href="css/shortBanner.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer"
    />
    <!--bootstrap-cdn-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <!--bootstrap-cdn-->

    <!--bootstrap-icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
    <!--bootstrap-icons-->

</head>

<body>
<?php include 'include/navbar.php'; ?>
<?php include 'include/pagesBanner.php'; ?>
    <div class="popup mt-5">
        <!-- top bar -->
        <div class="top-bar">
            <span class="close-btn"></span>
        </div>
        <!-- arrows -->
        <button class="arrow-btn left-arrow"><i class="fa-solid fa-arrow-left"></i></button>
        <button class="arrow-btn right-arrow"><i class="fa-solid fa-arrow-right"></i></button>
        <!-- image -->
        <img src="tree.jpg" class="large-image" alt="">
        <!-- image-index -->
        <h1 class="index">01</h1>
    </div>

    <div class="filter-row mt-5">
        <div class="filter-buttons">
            <ul id="filter-btns">
                <li class="active" data-target="all">ALL</li>
                <li data-target="Photography">Photography</li>
                <li data-target="Video">Videography</li>
                <li data-target="Ads">Advertisement</li>
            </ul>
        </div>
    </div>
    <div class="container mb-5">
        <div class="content8 galleryimage">
            <img src="tree.jpg" alt="image" height="100%" width="100%" class="image">
        </div>
        <div class="content1 galleryimage">
            <img src="tree.jpg" alt="image" height="100%" width="100%" class="image">
        </div>
        <div class="content2 galleryimage">
            <img src="tree.jpg" alt="image" height="100%" width="100%" class="image">
        </div>
        <div class="content3 galleryimage">
            <img src="tree.jpg" alt="image" height="100%" width="100%" class="image">
        </div>
        <div class="content4 galleryimage">
            <img src="tree.jpg" alt="image" height="100%" width="100%" class="image">
        </div>
        <div class="content5 galleryimage">
            <img src="tree.jpg" alt="image" height="100%" width="100%" class="image">
        </div>
        <div class="content6 galleryimage">
            <img src="tree.jpg" alt="image" height="100%" width="100%" class="image">
        </div>
        <div class="content7 galleryimage">
            <img src="tree.jpg" alt="image" height="100%" width="100%" class="image">
        </div>
        <div class="content9 galleryimage">
            <img src="tree.jpg" alt="image" height="100%" width="100%" class="image">
        </div>
        <div class="content10 galleryimage">
            <img src="tree.jpg" alt="image" height="100%" width="100%" class="image">
        </div>
    </div>
    <?php include 'include/workBanner.php'; ?>
<?php include 'include/footer.php'; ?>

    <script src="../js/projectDetail.js"></script>
    <script src="../js/filter.js"></script>
