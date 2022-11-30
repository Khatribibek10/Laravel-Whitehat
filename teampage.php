<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Teams</title>

    <!--external css-->
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/team-section.css">
    <link rel="stylesheet" href="css/happyclient.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/line.css">
    <link rel="stylesheet" href="css/shortBanner.css">

    <!--external css-->

    <!--bootstrap-cdn-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <!--bootstrap-cdn-->

    <!--bootstrap-icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
    <!--bootstrap-icons-->

</head>

<body class="just">
    <?php include 'include/navbar.php'; ?>
    <?php include 'include/pagesBanner.php'; ?>
    <div class="team-section-div">
        <!--Team-->
        <section class="team-section" id="team-member">
            <div class="team-container">
                <p class="text-center" style="font-size: 2rem;">Members</p>
                <h1 class="line"></h1>
                <div class="team-row">
                    <?php
                    // pagination start 
                    
                    $perPage = 6;

                    // Calculate Total pages
                    $stmt = $conn->query('SELECT count(*) FROM team_members');
                    $total_results = $stmt->fetchColumn();
                    $total_pages = ceil($total_results / $perPage);

                    // Current page
                    $page = isset($_GET['page']) ? $_GET['page'] : 1;
                    $starting_limit = ($page - 1) * $perPage;
                                        
                    //pagination end
                    
                    $sql_team_members = "SELECT * FROM team_members order by id limit $starting_limit, $perPage";
                    $stmt_team_members = $conn->prepare($sql_team_members);
                    $stmt_team_members->execute();
                    $data_Count = $stmt_team_members->rowCount();


                    while ($row_team = $stmt_team_members->fetch(PDO::FETCH_ASSOC)) {

                    ?>


                    <div class="team-card">
                        <div class="card-img">
                            <img src="upload/team/<?php echo $row_team['image'] ?>" width="100%" height="100%"
                                alt="<?php echo $row_team['name'] ?>">
                        </div>
                        <div class="card-info">
                            <h3>
                                <?php echo $row_team['name'] ?>
                            </h3>
                            <p>
                                <?php echo $row_team['degisnation'] ?>
                            </p>
                            <div class="social-icons">
                                <?php if (($row_team['linkdin_link']) != null) { ?>
                                <a href="<?php echo $row_team['facebook_link'] ?>"><img src="assets/icons/facebook.svg"
                                        alt="facebook"></a>
                                <a href="<?php echo $row_team['twitter_link'] ?>"><img src="assets/icons/twitter.svg"
                                        alt="twitter"></a>
                                <a href="<?php echo $row_team['instagram_link'] ?>"><img
                                        src="assets/icons/instagram.svg" alt="instagram"></a>
                                <a href="<?php echo $row_team['linkdin_link'] ?>"><img src="assets/icons/linkedin.svg"
                                        alt="linkedin"></a>
                                <?php } else { ?>
                                <div class="swiper-slide" style="color:crimson">No Social icons Found</div>

                                <?php } ?>


                            </div>
                        </div>
                    </div>
                    <!-- card end -->
                    <?php
                    }

                    ?>
                </div>
            </div>

            <h3 class="line2"></h3>


            <!-- pagination start -->



            <div aria-label="Page navigation example">
                <ul class="pagination justify-content-center">
                    
                    <?php
                    for ($page = 1; $page <= $total_pages; $page++) { ?>

                    <li class="page-item"><a class="page-link" href="<?php echo "?page=$page"; ?>">
                            <?php echo $page; ?>

                            <?php } ?>
                        </a></li>
                    
                </ul>
            </div>


    </div>
    <!-- pagination ends -->

    </section>
    </div>
</body>




<?php include 'include/workBanner.php'; ?>
<?php include 'include/footer.php'; ?>