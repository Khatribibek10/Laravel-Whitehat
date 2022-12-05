<?php include 'component/admin_header.php' ?>

<section class="main">
    <?php include 'component/admin_sidebar.php' ?>
    <div class="main--content">
        <div class="recent--statement1">
            <div class="add-team mt-3">
                <a href="addProjectForm.php" class="text-decoration-none"> <button class="btn btn-secondary">Add
                        Project</button></a>
            </div>
            <div class="title">
                <h2 class="section--title">Listed Project</h2>

            </div>
            <div class="table">
                <?php include 'include/messagebox.php' ?>
                <table>
                    <thead>

                        <tr>
                            <th>Id</th>
                            <th>Project Title</th>
                            <th>Project Category</th>
                            <th>Image</th>
                            <th>Project Status</th>
                            <th>Action</th>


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


                        $sql_member_list = "SELECT * FROM project limit $starting_limit, $perPage ";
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
                                <?php if (($row_member['project_category']) == 'Photography') { ?>
                                <img src="../upload/project/<?php echo $row_member['img_name']; ?>" alt="images"
                                    width="100px" height="100px">
                                <?php } else { ?>
                                <img src="https://img.youtube.com/vi/<?php echo $row_member['video_link']; ?>/hqdefault.jpg"
                                    class="img-fluid" alt="image">
                                <?php } ?>
                            </td>
                            <td>
                                <?php echo $row_member['project_status']; ?>
                            </td>


                            <td class="colspanrow">
                                <?php if ($result = ($row_member['project_status']) == 'ongoing') { ?>
                                <a href="include/updateProjectStatus.php?id=<?php echo $row_member['id']; ?>"><button
                                        class="bg-success">Completed</button></a>
                                <a href="include/deleteProject.php?id=<?php echo $row_member['id']; ?>"><button
                                        class="bg-danger">Delete</button></a>
                                <?php } else { ?>
                                <button onclick="myFunction();" style="background-color: #dc4e41;">Delete</button></a>
                                <?php } ?>
                            </td>

                        </tr>

                        <script>
                            function myFunction() {
                                if (confirm("Are you sure you want delete?") == true) {
                                    //location.href='viewMenu.php';
                                    location.href = "include/deleteProject.php?id=<?php echo $row_member['id']; ?>"
                                } else {
                                    location.href = "viewProject.php";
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