<?php 
error_reporting(0);
    $accessToken = $_COOKIE['access_token'];
    if(!isset($accessToken)){
        echo '<script>alert("Please Login to access this page.");window.location.href="index.php";</script>';
    }else{
?>
<head>
<?php $page_name = $_GET['page']; ?>
    <title><?php echo $page_name; ?></title>
</head>
<?php include 'include/navbar.php'; ?>

<?php //include 'include/pagesBanner.php'; 
?>
<section class="pages-banner" style="width: 100%;height: 60vh;display: flex;justify-content: center;align-items: center;background-image: linear-gradient(rgba(0, 0, 0, 0.527), rgba(0, 0, 0, 0.5)), url('assets/images/banner.jpg');background-repeat: no-repeat;background-size: cover;">
    <div class="row">
        <div class="col-12">
            <div class="banner-content">
                <!-- Head Title-->
                <?php
                
                //$curPageName = substr($_SERVER["SCRIPT_NAME"], strrpos($_SERVER["SCRIPT_NAME"], "/") + 1);
                // $conn = openConn();
                // $title_sql = "SELECT title from menu where url = '$curPageName'";
                // $stmt_title = $conn->prepare($title_sql);
                // $stmt_title->execute();
                // $row_title = $stmt_title->fetch(PDO::FETCH_ASSOC); ?>
                <h3><?php echo $page_name; ?></h3>
            </div>
        </div>
    </div>
</section>
<section class="container">
    <ul class="gallery">
        <li class="filter active" data-filter="all">All</li>
        <li class="filter" data-filter="Photography">Photography</li>
        <li class="filter" data-filter="Videography">Videography</li>
        <li class="filter" data-filter="Advertisement">Advertisement</li>
        <li class="filter" data-filter="Graphic Designing">Graphic Designing</li>
    </ul>
    <div class="project-files">
        <?php
        $conn = OpenConn();
        $page_name = $_GET['page'];
        $sql_portfolio = "SELECT * FROM portfolio WHERE `portfolio_name` = '$page_name'";
        $stmt_portfolio = $conn->prepare($sql_portfolio);
        $stmt_portfolio->execute();

        while ($row_portfolio = $stmt_portfolio->fetch(PDO::FETCH_ASSOC)) {
            $portfolio_id = $row_portfolio['id'];
            $sql_project = "SELECT * FROM project WHERE portfolio_id = $portfolio_id";
            $stmt_project = $conn->prepare($sql_project);
            $stmt_project->execute();
            $data_Count = $stmt_project->rowCount();

            if ($data_Count < 1) { ?>
                <div class="itembox">
                    <h1>No Project data</h1>
                </div>
                <?php } else {
                while ($row_project = $stmt_project->fetch(PDO::FETCH_ASSOC)) {
                    $project_id = $row_project['portfolio_id'];
                    $project_category = $row_project['project_category'];
                    if ($project_category == 'Photography') {
                ?>
                        <div class="itembox Photography">
                            <img src="upload/portfolio/<?php echo $row_project['project_link']; ?>" alt="">
                        </div>
                    <?php
                    } elseif ($project_category == 'Videography') {
                    ?>
                        <div class="itembox Videography">
                            <?php include 'include/videography.php'; ?>
</div> 
                            <!--<img src="<?php //echo $row_project['project_link']; ?>" alt="">-->
                    <?php
                    } elseif ($project_category == 'Advertisement') {
                    ?>
                        <div class="itembox Advertisement">
                            <img src="upload/portfolio/<?php echo $row_project['project_link']; ?>" alt="">
                        </div>
                    <?php
                    } elseif ($project_category == 'Graphic Designing') {
                    ?>
                        <div class="itembox Grpahic Designing">
                            <img src="upload/portfolio/<?php echo $row_project['project_link']; ?>" alt="">
                        </div>
        <?php
                    }
                }
            }
        } ?>
    </div>
</section>

<script src="app.js"></script>
<?php include 'include/workBanner.php'; ?>

<?php include 'include/footer.php'; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js" integrity="sha512-Zq2BOxyhvnRFXu0+WE6ojpZLOU2jdnqbrM1hmVdGzyeCa1DgM3X5Q4A/Is9xA1IkbUeDd7755dNNI/PzSf2Pew==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="js/projectDetail.js"></script>
<script src="js/filter.js"></script>
<script src="js/projectDetail.js"></script>

<?php } ?>