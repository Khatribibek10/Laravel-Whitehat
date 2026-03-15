<?php include 'component/admin_header.php' ?>


<!--Main-->
<section class="main">
    <?php include 'component/admin_sidebar.php' ?>
    <div class="main--content">
        <div class="addContact-container">
            <div class="row mt-5">
                <div class="addContact-sec">
                    <h2 class="text-center">Add Project Form</h2>


                    <!-- addContact Form -->
                    <form class="testinomial-form" name="addTestinomial" action="include/addProject.php" method="POST"
                        enctype="multipart/form-data">

                        <label for="client_name" class="form_label pt-3"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">PortFolio Name</label>

                        <select class="form-select" name="portfolio_id">
                            <?php
                            $sql_member_list = "SELECT * FROM portfolio";
                            $stmt_member_list = $conn->prepare($sql_member_list);
                            $stmt_member_list->execute();
                            while ($row = $stmt_member_list->fetch(PDO::FETCH_ASSOC)) {

                            ?>
                            <option value="<?php echo $row['id']; ?>">
                                <?php echo $row['portfolio_name']; ?>
                            </option>

                            <?php
                            }
                            ?>
                        </select>



                        <label for="project_title" class="form_label pt-3"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Project Title</label>
                        <input type="text" id="project_title" name="project_title" class="form__input " autocomplete="off"
                            placeholder="Enter Project Title" required>

                        <label for="project_category" class="form_label pt-3"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Project Category</label>
                        <select class="form-select" name="project_category">
                            <option value="Photography">Photography</option>
                            <option value="Videography">Videography</option>
                            <option value="Advertisement">Advertisement</option>
                            <option value="Graphic Designing">Graphic Designing</option>
                        </select>

                        <label for="video_link" class="form_label pt-3"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Youtube Video id (optional)</label>
                        <input type="text" id="video_link" name="video_link" class="form__input "
                            placeholder="Enter video link">

                        <label for="images" class="form_label pt-3"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Upload Images (optional)</label>
                        <input type="file" multiple id="images" name="images[]" class="form__input ">

                        <label for="project_status" class="form_label pt-3"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Project Status</label>
                        <select class="form-select" name="project_status">
                            <option value="ongoing">Ongoing</option>
                            <option value="completed">Completed</option>

                        </select>

                        <div class="form-check">
                            <input type="submit" name="submit" value="Add" class="btn btn-Add">
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>
<?php include 'component/admin_footer.php' ?>