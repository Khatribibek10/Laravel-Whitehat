<!--Project-->
<!--image card layout start-->
<section id="project-section">
    <div class="project-container">
        <h2 class="text-center">Our Project</h2>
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
        <!--View Button-->
        <div class="btn-container">
        <a href="index.php">  <button class="btn-see mb-4">View All</button></a>
        </div>

        <!--image row end-->

    </div>
</section>
<!--image card layout end-->
<!--Project End-->