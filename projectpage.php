<?php 
    error_reporting(0);
    $accessToken = $_COOKIE['cookie_email'];
    if(!isset($accessToken)){
        echo '<script>alert("Please Login to access this page.");window.location.href="index.php";</script>';
    }else{
?>

<?php include 'include/navbar.php'; ?>
<?php include 'include/pagesBanner.php'; ?>
<!-- Sponsor Slider-->
<?php include 'include/sponsorSlide.php'; ?>
<!--End of Sponsor SLide -->
<h1 class="line"></h1>
<div class="project_container">
    
    <?php
    $conn = OpenConn();
        $sql_portfolio = "SELECT * FROM portfolio";
    $stmt_portfolio = $conn->prepare($sql_portfolio);
    $stmt_portfolio->execute();
            while ($row_project = $stmt_portfolio->fetch(PDO::FETCH_ASSOC)) {
                $id = $row_project['id'];
    ?>
        
            <div class="card">
                <div class="imgBx">
                    <img src="upload/portfolio/<?php echo $row_project['portfolio_logo'] ?>" alt="">
                </div>
                <div class="content">
                    <div class="contentBx">
                        <h3><?php echo $row_project['portfolio_name']; ?></h3>
                    </div>
                        <a href="projectDetail.php?page=<?php echo $row_project['portfolio_name']; ?>">See Projects</a>
                </div>
            </div>
     
            <?php } ?>
            </div>
            <h1 class="line"></h1>
            
 

    

<?php //} 
?>
<?php include 'include/workBanner.php'; ?>
<?php include 'include/footer.php'; ?>
            <?php } ?>