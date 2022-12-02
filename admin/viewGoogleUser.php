<?php include 'component/admin_header.php' ?>

<section class="main">
    <?php include 'component/admin_sidebar.php' ?>
    <div class="main--content">
        <div class="recent--statement1">

            <div class="title">
                <h2 class="section--title">View Google User</h2>

            </div>
            <div class="table">
                <?php include 'include/messagebox.php' ?>
                <table class="text-center">
                    <thead >
                        <tr>
                            <th>Id</th>
                            <th>Full Name</th>
                            <th>Email</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        // pagination start 
                        
                        $perPage = 7;

                        // Calculate Total pages
                        $stmt = $conn->query('SELECT count(*) FROM google_user');
                        $total_results = $stmt->fetchColumn();
                        $total_pages = ceil($total_results / $perPage);

                        // Current page
                        $page = isset($_GET['page']) ? $_GET['page'] : 1;
                        $starting_limit = ($page - 1) * $perPage;
                        $serial_no = 1;


                        $sql_member_list = "SELECT * FROM google_user order by google_id desc limit $starting_limit, $perPage ";
                        $stmt_member_list = $conn->prepare($sql_member_list);
                        $stmt_member_list->execute();

                        while ($row_member = $stmt_member_list->fetch(PDO::FETCH_ASSOC)) {


                        ?>


                        <tr>
                            <td>
                                <?php echo ($serial_no++); ?>
                            </td>

                            <th>
                                <?php echo $row_member['fullname']; ?>
                            </th>
                            <th>
                                <?php echo $row_member['google_email']; ?>
                            </th>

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