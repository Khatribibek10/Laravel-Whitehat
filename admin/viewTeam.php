<?php include 'component/admin_header.php' ?>

<section class="main">
    <?php include 'component/admin_sidebar.php' ?>
    <div class="main--content">
        <div class="recent--statement1">
            <div class="add-team mt-3">
                <a href="addTeamForm.php" class="text-decoration-none"> <button class="btn btn-secondary">Add
                        Team</button></a>
            </div>
            <div class="title">
                <h2 class="section--title">Listed Team</h2>

            </div>
            <div class="table">
                <?php include 'include/messagebox.php' ?>
                <table>
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Full Name</th>
                            <th>Image</th>
                            <th>Desgisnation</th>
                            <th>Facebook</th>
                            <th>Twitter</th>
                            <th>Instagram</th>
                            <th>Linkdin</th>
                            <th>Action</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php

                    // pagination start 
                    
                    $perPage = 3;

                    // Calculate Total pages
                    $stmt = $conn->query('SELECT count(*) FROM team_members');
                    $total_results = $stmt->fetchColumn();
                    $total_pages = ceil($total_results / $perPage);

                    // Current page
                    $page = isset($_GET['page']) ? $_GET['page'] : 1;
                    $starting_limit = ($page - 1) * $perPage;
                    $serial_no = 1;


                    $sql_member_list = "SELECT * FROM team_members limit $starting_limit, $perPage";
                    $stmt_member_list = $conn->prepare($sql_member_list);
                    $stmt_member_list->execute();

                    while ($row_member = $stmt_member_list->fetch(PDO::FETCH_ASSOC)) {

                    ?>


                        <tr>
                            <td>
                                <?php echo ($serial_no++); ?>
                            </td>
                            <td>
                                <?php echo $row_member['name']; ?>
                            </td>
                            <td><img src="../upload/team/<?php echo $row_member['image']; ?>" alt=""></td>
                            <td>
                                <?php echo $row_member['degisnation']; ?>
                            </td>
                            <td>
                                <?php echo $row_member['facebook_link']; ?>
                            </td>
                            <td>
                                <?php echo $row_member['twitter_link']; ?>
                            </td>
                            <td>
                                <?php echo $row_member['instagram_link']; ?>
                            </td>
                            <td>
                                <?php echo $row_member['linkdin_link']; ?>
                            </td>
                            <td class="colspanrow">
                                <a href="editTeamForm.php?id=<?php echo $row_member['id']; ?>"><button
                                        class="bg-light">Edit</button></a>
                                <button onclick="myFunction()" style="background-color: #dc4e41;">Delete</button>
                            </td>

                        </tr>
                        <script>
                            function myFunction() {
                                if (confirm("Are you sure you want delete?") == true) {
                                    //location.href='viewMenu.php';
                                    location.href = "include/deleteTeam.php?id=<?php echo $row_member['id']; ?>"
                                } else {
                                    location.href = "viewTeam.php";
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