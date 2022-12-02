<?php include 'component/admin_header.php'; ?>

<?php

$stmt = $conn->query('SELECT count(*) FROM team_members');
$total_team = $stmt->fetchColumn();

$stmt1 = $conn->query('SELECT count(*) FROM portfolio');
$total_Project = $stmt1->fetchColumn();

$stmt2 = $conn->query('SELECT count(*) FROM client_testinomials');
$total_client_testinomial = $stmt2->fetchColumn();

$stmt3 = $conn->query('SELECT count(*) FROM portfolio');
$total_portfolio = $stmt3->fetchColumn();

$stmt4 = $conn->query('SELECT count(*) FROM google_user');
$total_google_user = $stmt4->fetchColumn();


?>

<section class="main">

    <?php include 'component/admin_sidebar.php'; ?>
    <!--Main Content Start-->
    <div class="main--content">
        <div class="overview">
            <div class="title">
                <h2 class="section--title">Welcome, <span style="color: black;">Admin</span></h2>
            </div>

            <!--Dashboard Cards-->
            <div class="cards">
                <div class="card card-1">
                    <div class="card--data">
                        <div class="card--content text-center">
                            <h5 class="card--title">Total Team Member</h5>
                            <h1>
                                <?php echo ($total_team); ?>
                            </h1>
                        </div>
                    </div>
                </div>
                <div class="card card-2">
                    <div class="card--data">
                        <div class="card--conten text-center">
                            <h5 class="card--title">Total Portfolio</h5>
                            <h1>
                                <?php echo ($total_portfolio); ?>
                            </h1>
                        </div>
                    </div>
                </div>
                <div class="card card-3">
                    <div class="card--data">
                        <div class="card--content text-center">
                            <h5 class="card--title">Total Project</h5>
                            <h1>
                                <?php echo ($total_Project); ?>
                            </h1>
                        </div>
                    </div>
                </div>
                <div class="card card-4">
                    <div class="card--data">
                        <div class="card--content text-center">
                            <h5 class="card--title">Total Client Testinomial</h5>
                            <h1>
                                <?php echo ($total_client_testinomial); ?>
                            </h1>
                        </div>
                    </div>
                </div>
                <div class="card card-5">
                    <div class="card--data">
                        <div class="card--content text-center">
                            <h5 class="card--title">Total Google User</h5>
                            <h1>
                                <?php echo ($total_google_user); ?>
                            </h1>
                        </div>
                    </div>
                </div>

            </div>
            <!-- cards end -->

        </div>

        <!--Statement Section Started-->
        <div class="recent--statement">
            <div class="title">
                <h2 class="section--title">Recent Projects</h2>
                <a href="viewProject.php">
                    <button class="btn-viewAll">View All</button>
                </a>

            </div>
            <div class="table">
                <table>
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Project Title</th>
                            <th>Project Category</th>
                            <th>Project Status</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        // pagination start 
                        
                        $perPage = 7;

                        // Calculate Total pages
                        $stmt = $conn->query('SELECT count(*) FROM project');
                        $total_results = $stmt->fetchColumn();
                        $total_pages = ceil($total_results / $perPage);

                        // Current page
                        $page = isset($_GET['page']) ? $_GET['page'] : 1;
                        $starting_limit = ($page - 1) * $perPage;
                        $serial_no = 1;


                        $sql_member_list = "SELECT * FROM project order by id desc limit $starting_limit, $perPage ";
                        $stmt_member_list = $conn->prepare($sql_member_list);
                        $stmt_member_list->execute();

                        while ($row_member = $stmt_member_list->fetch(PDO::FETCH_ASSOC)) {


                        ?>


                        <tr>
                            <td>
                                <?php echo ($serial_no++); ?>
                            </td>

                            <td>
                                <?php echo $row_member['project_title']; ?>
                            </td>
                            <td>
                                <?php echo $row_member['project_category']; ?>
                            </td>

                            <td>
                                <?php echo $row_member['project_status']; ?>
                            </td>



                        </tr>

                        <?php } ?>


                    </tbody>

                </table>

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

        </div>

    </div>
</section>

<?php include 'component/admin_footer.php'; ?>