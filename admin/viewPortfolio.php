<?php include 'component/admin_header.php' ?>

<section class="main">
    <?php include 'component/admin_sidebar.php' ?>
    <div class="main--content">
        <div class="recent--statement1">
            <div class="add-portfolio mt-3">
                <a href="addPortfolioForm.php" class="text-decoration-none"> <button class="btn btn-secondary">Add
                        Portfolio</button></a>
            </div>
            <div class="title">
                <h2 class="section--title">Listed Portfolio</h2>

            </div>
            <div class="table">
                <table>
                    <?php include 'include/messagebox.php' ?>
                    <thead>
                        <tr>
                            <th>S.N</th>
                            <th>Portfolio Name</th>
                            <th>Portfolio Logo</th>
                            <th>Action</th>


                        </tr>
                    </thead>
                    <tbody>
                        <?php
                    // pagination start 
                    
                    $perPage = 6;

                    // Calculate Total pages
                    $stmt = $conn->query('SELECT count(*) FROM portfolio');
                    $total_results = $stmt->fetchColumn();
                    $total_pages = ceil($total_results / $perPage);

                    // Current page
                    $page = isset($_GET['page']) ? $_GET['page'] : 1;
                    $starting_limit = ($page - 1) * $perPage;


                    $sql_member_list = "SELECT * FROM portfolio LIMIT $starting_limit, $perPage";
                    $stmt_member_list = $conn->prepare($sql_member_list);
                    $stmt_member_list->execute();
                    $serial_no = 1;
                    while ($row_member = $stmt_member_list->fetch(PDO::FETCH_ASSOC)) {

                    ?>


                        <tr>
                            <td>
                                <?php echo ($serial_no++); ?>
                            </td>
                            <td>
                                <?php echo $row_member['portfolio_name']; ?>
                            </td>
                            <td><img src="../upload/portfolio/<?php echo $row_member['portfolio_logo']; ?>" alt=""></td>

                            <td class="colspanrow">
                                <a href="editPortfolioForm.php?id=<?php echo $row_member['id']; ?>"><button
                                        class="bg-light">Edit</button></a>
                                <button onclick="myFunction()" style="background-color: #dc4e41;">Delete</button>
                            </td>

                        </tr>
                        <script>
                            function myFunction() {
                                if (confirm("Are you sure you want delete?") == true) {
                                    //location.href='viewMenu.php';
                                    location.href = "include/deletePortfolio.php?id=<?php echo $row_member['id']; ?>"
                                } else {
                                    location.href = "viewPortfolio.php";
                                }
                            }
                        </script>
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