<?php include 'include/navbar.php'; ?>
<?php include 'include/pagesBanner.php'; ?>
<!-- Sponsor Slider-->
<?php include 'include/sponsorSlide.php'; ?>
<!--End of Sponsor SLide -->
<section id="project-section" style="background:#f0f0f0;">
    <div class="project-container">
        <h1 class="line"></h1>
        <!--image row start-->
        <div class="project-row">
            <!--image card start-->
            <?php
            $conn = OpenConn();
            $sql_project = "SELECT * FROM portfolio LIMIT 0,4";
            $stmt_project = $conn->prepare($sql_project);
            $stmt_project->execute();

            while ($row_project = $stmt_project->fetch(PDO::FETCH_ASSOC)) {
                $id = $row_project['id'];
            ?>
                <div class="image">
                    <img src="upload/portfolio/<?php echo $row_project['portfolio_logo'] ?>" alt="">
                    <div class="details">
                        <h2><?php //echo $row_project['portfolio_name']; 
                            ?></h2>
                        <!-- <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p> -->
                        <div class="btn-live">
                            <a href="projectDetail.php?page=<?php echo $row_project['portfolio_name']; ?>" class="go-live">See <span>Projects</span></a>
                            <div class="icon-links">
                                <a href="#"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        <div class="project-row">
            <!--image card start-->
            <?php
            $conn = OpenConn();
            $sql_project = "SELECT * FROM portfolio LIMIT 4,8";
            $stmt_project = $conn->prepare($sql_project);
            $stmt_project->execute();

            while ($row_project = $stmt_project->fetch(PDO::FETCH_ASSOC)) {
                $id = $row_project['id'];
            ?>
                <div class="image">
                    <img src="upload/portfolio/<?php echo $row_project['portfolio_logo'] ?>" alt="">
                    <div class="details">
                        <h2><?php //echo $row_project['portfolio_name']; 
                            ?></h2>
                        <!-- <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p> -->
                        <div class="btn-live">
                            <a href="projectDetail.php?page=<?php echo $row_project['portfolio_name']; ?>" class="go-live">See <span>Projects</span></a>
                            <div class="icon-links">
                                <a href="#"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        <!--image row end-->
        <h1 class="line mt-5"></h1>
    </div>
</section>

<!-- <div class="project-container mb-5" style="width: 1320px;">
        <?php
        // $conn = OpenConn();
        // $sql_project = "SELECT * FROM portfolio";
        // $stmt_project = $conn->prepare($sql_project);
        // $stmt_project->execute();

        // while($row_project = $stmt_project->fetch(PDO::FETCH_ASSOC)){
        //     $id = $row_project['id'];
        ?>
            <h2 class="text-center  mt-3 mb-3"><?php //echo $row_project['portfolio_name']; 
                                                ?> Projects</h2>
            <h1 class="line"></h1> -->
<!--image row start-->
<!-- <div class="project-row"> -->
<!--image card start-->
<!-- <div class="image">
                    <img src="assets/images/b.jpg" alt="">
                    <div class="details">
                        <h2>Photography</span></h2>
                        <div class="btn-live">
                            <a href="#" class="go-live">View <span>Projects</span></a>
                            <div class="icon-links">
                                <a href="#"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                    </div>
                </div> -->
<!--image card end-->
<!--image card start-->
<!-- <div class="image">
                    <img src="assets/images/b.jpg" alt="">
                    <div class="details">
                        <h2>Honda <span>Photograpgy</span></h2>
                        <div class="btn-live">
                            <a href="#" class="go-live">View <span>Projects</span></a>
                            <div class="icon-links">
                                <a href="#"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                    </div>
                </div> -->
<!--image card end-->

<!--image card start-->
<!-- <div class="image">
                    <img src="assets/images/b.jpg" alt="">
                    <div class="details">
                        <h2>Honda <span>Photograpgy</span></h2>
                        <div class="btn-live">
                            <a href="#" class="go-live">View <span>Projects</span></a>
                            <div class="icon-links">
                                <a href="#"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                    </div>
                </div> -->
<!--image card end-->

<!--image card start-->
<!-- <div class="image">
                    <img src="assets/images/b.jpg" alt="">
                    <div class="details">
                        <h2>Honda <span>Photograpgy</span></h2>
                        <div class="btn-live">
                            <a href="#" class="go-live">View <span>Projects</span></a>
                            <div class="icon-links">
                                <a href="#"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                    </div>
                </div> -->
<!--image card end-->
<!-- </div> -->
<!-- <h2 class="text-center mt-5 mb-3">Bajaj Projects</h2>
            <h1 class="line"></h1>
            <div class="project-row"> -->
<!--image card start-->
<!-- <div class="image">
                    <img src="assets/images/b.jpg" alt="">
                    <div class="details">
                        <h2>Honda <span>Photograpgy</span></h2>
                        <div class="btn-live">
                            <a href="#" class="go-live">View <span>Projects</span></a>
                            <div class="icon-links">
                                <a href="#"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                    </div>
                </div> -->
<!--image card end-->
<!--image card start-->
<!-- <div class="image">
                    <img src="assets/images/b.jpg" alt="">
                    <div class="details">
                        <h2>Honda <span>Photograpgy</span></h2>
                        <div class="btn-live">
                            <a href="#" class="go-live">View <span>Projects</span></a>
                            <div class="icon-links">
                                <a href="#"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                    </div>
                </div> -->
<!--image card end-->

<!--image card start-->
<!-- <div class="image">
                    <img src="assets/images/b.jpg" alt="">
                    <div class="details">
                        <h2>Honda <span>Photograpgy</span></h2>
                        <div class="btn-live">
                            <a href="#" class="go-live">View <span>Projects</span></a>
                            <div class="icon-links">
                                <a href="#"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                    </div>
                </div> -->
<!--image card end-->

<!--image card start-->
<!-- <div class="image">
                    <img src="assets/images/b.jpg" alt="">
                    <div class="details">
                        <h2>Honda <span>Photograpgy</span></h2>
                        <div class="btn-live">
                            <a href="#" class="go-live">View <span>Projects</span></a>
                            <div class="icon-links">
                                <a href="#"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                    </div>
                </div> -->
<!--image card end-->
<!-- </div> -->
<?php //} 
?>
<!-- </div>

    </section> -->


<?php include 'include/workBanner.php'; ?>
<?php include 'include/footer.php'; ?>