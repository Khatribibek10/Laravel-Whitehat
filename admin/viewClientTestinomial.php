<?php include 'component/admin_header.php' ?>

<section class="main">
    <?php include 'component/admin_sidebar.php' ?>
    <!--Main Content Start-->
    <div class="main--content">
        <div class="recent--statement1">
            <div class="add-client mt-3">
                <a href="addClientTestinomialForm.php" class="text-decoration-none"> <button
                        class="btn btn-secondary">Add
                        Client Testinomial</button></a>
            </div>
            <div class="title">
                <h2 class="section--title">Listed Client</h2>

            </div>
            <div class="table">
                <table>
                    <thead>
                        <tr>
                            <th>S.N</th>
                            <th>Client Name</th>
                            <th>Client Image</th>
                            <th>Client Degisnation</th>
                            <th>Client Say</th>
                            <th>Action</th>


                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        // pagination start 
                        
                        $perPage = 5;

                        // Calculate Total pages
                        $stmt = $conn->query('SELECT count(*) FROM client_testinomials');
                        $total_results = $stmt->fetchColumn();
                        $total_pages = ceil($total_results / $perPage);

                        // Current page
                        $page = isset($_GET['page']) ? $_GET['page'] : 1;
                        $starting_limit = ($page - 1) * $perPage;

                        $sql_testinomial_list = "SELECT * FROM client_testinomials limit $starting_limit, $perPage";
                        $stmt_testinomial_list = $conn->prepare($sql_testinomial_list);
                        $stmt_testinomial_list->execute();
                        $serial_no = 1;
                        while ($row_client = $stmt_testinomial_list->fetch(PDO::FETCH_ASSOC)) {

                        ?>


                        <tr>
                            <td>
                                <?php echo ($serial_no++); ?>
                            </td>
                            <td>
                                <?php echo $row_client['client_name']; ?>
                            </td>
                            <td><img src="../upload/client/<?php echo $row_client['client_image']; ?>"
                                    alt="Client Image">
                            </td>
                            <td>
                                <?php echo $row_client['client_degisnation']; ?>
                            </td>
                            <td style="text-align: justify;">
                                <?php echo $row_client['client_say']; ?>
                            </td>


                            <td class="colspanrow">
                                <a href="editClientTestionamialForm.php?id=<?php echo $row_client['id']; ?>"><button
                                        class="bg-light">Edit</button></a>
                                <button onclick="myFunction()" style="background-color: #dc4e41;">Delete</button>
                            </td>
                            <!--include/deleteClientTestinomial.php?id=<?php //echo $row_client['id']; ?>-->

                    </tr>
                    <script>
function myFunction() {
  if (confirm("Are you sure you want delete?") == true) {
    //location.href='viewMenu.php';
    location.href="include/deleteClientTestinomial.php?id=<?php echo $row_client['id']; ?>"
  } else {
    location.href="viewClientTestinomial.php";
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