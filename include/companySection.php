<!-- Happy Client -->
<!-- <section id="happyclient-section">
    <div class="counter-up">
        <div class="content">
            <div class="box">
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class=" counter ">724</div>
                <div class="text ">Working Teams</div>
            </div>
            <div class="box ">
                <div class="icon "><i class="fas fa-list "></i></div>
                <div class="counter ">508</div>
                <div class="text ">Completed Projects</div>
            </div>
            <div class="box ">
                <div class="icon "><i class="fas fa-users "></i></div>
                <div class="counter ">436</div>
                <div class="text ">Happy Clients</div>
            </div>
            <div class="box ">
                <div class="icon ">
                    <i class="fas fa-history"></i>
                </div>
                <div class=" counter ">120</div>
                <div class="text ">Years od Experience</div>
            </div>
        </div>
    </div>
</section> -->
<!-- Happy Client End-->
<?php

$stmt = $conn->query('SELECT count(*) FROM team_members');
$total_team = $stmt->fetchColumn();

$stmt1 = $conn->query('SELECT count(*) FROM team_members');
$total_Project = $stmt1->fetchColumn();

$stmt2 = $conn->query('SELECT count(*) FROM client_testinomials');
$total_client_testinomial = $stmt2->fetchColumn();

$stmt3 = $conn->query('SELECT count(*) FROM portfolio');
$total_portfolio = $stmt3->fetchColumn();
?>


<!-- Happy Client -->
<section id="happyclient-section">
    <div class="counter-up">
        <div class="content">
            <div class="box">
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class=" counter "><?php echo "$total_team"; ?></div>
                <div class="text ">Working Teams</div>
            </div>
            <div class="box ">
                <div class="icon "><i class="fas fa-list "></i></div>
                <div class="counter "><?php echo "$total_Project"; ?></div>
                <div class="text ">Completed Projects</div>
            </div>
            <div class="box ">
                <div class="icon "><i class="fas fa-users "></i></div>
                <div class="counter "><?php echo "$total_client_testinomial"; ?></div>
                <div class="text ">Happy Clients</div>
            </div>
            <div class="box ">
                <div class="icon ">
                    <i class="fas fa-history"></i>
                </div>
                <div class=" counter "><?php echo "$total_portfolio"; ?></div>
                <div class="text ">Total PortFolio</div>
            </div>
        </div>
    </div>
</section>
<!-- Happy Client End-->