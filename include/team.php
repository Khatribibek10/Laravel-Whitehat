<!--Team-->
<section class="team-section">
    <div class="team-container">
        <h2 class="text-center">Our Team</h2>
        <h1 class="line"></h1>
        <!-- <h3 class="text-center">Meet Our Creative Team</h3> -->
        <div class="team-row">
            <!-- card start -->
            <?php
            $conn = openConn();
            $sql_team_members = "SELECT * FROM team_members";
            $stmt_team_members = $conn->prepare($sql_team_members);
            $stmt_team_members->execute();
            $data_Count = $stmt_team_members->rowCount();

            if ($data_Count < 1) { ?>
            <div class="swiper-slide" style="color:crimson">No Client Testinomial Found</div>

            <?php
            } else {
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
                        <a href="<?php echo $row_team['instagram_link'] ?>"><img src="assets/icons/instagram.svg"
                                alt="instagram"></a>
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
            }
            ?>
        </div>
        <div class="btn-container">
            <a href="teampage.php" class="text-decoration-none" style="margin-right: 65px;"><button class="btn-see mb-4">View All</button></a>
        </div>
    </div>
</section>
<!--Team Section End-->