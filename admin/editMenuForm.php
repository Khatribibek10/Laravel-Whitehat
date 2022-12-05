<?php include 'component/admin_header.php' ?>


<section class="main">
    <?php include 'component/admin_sidebar.php' ?>
    <div class="main--content">
        <div class="addContact-container">
            <div class="row mt-5">
                <div class="addContact-sec">
                    <h2 class="text-center">Update Team</h2>

                    <?php
                    $menu_id = $_GET['id'];
                    $sql_menu_list = "SELECT * FROM menu WHERE id = $menu_id ";
                    $stmt_menu_list = $conn->prepare($sql_menu_list);
                    $stmt_menu_list->execute();
                    $serial_no = 1;
                    while ($row = $stmt_menu_list->fetch(PDO::FETCH_ASSOC)) {

                    ?>


                    <!-- updateTeam Form -->
                    <form class="updateMenu-form" name="updateMenu" action="include/updateMenu.php" method="POST"
                        enctype="multipart/form-data">
                        <input type="hidden" value="<?php echo $row['id'] ?>" name="id">

                        <label for="menuTitle" class="form-label"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Menu
                            Title</label>
                        <input type="text" id="menuTitle" value="<?php echo $row['title']; ?>" name="menuTitle" autocomplete="off"
                            class="form__input" placeholder="menuTitle" required>
                        <label for="urlPath" class="form-label"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Enter
                            Path for URL</label>
                        <input type="text" id="urlPath" value="<?php echo $row['url']; ?>" name="urlPath" autocomplete="off"
                            class="form__input" placeholder="Enter Path for URL" required>


                        <div class="form-check">
                            <input type="submit" name="submit" value="Update" class="btn btn-Add">
                        </div>
                    </form>

                    <?php } ?>
                </div>

            </div>
        </div>
    </div>
</section>
<!--Main Ended-->


<?php include 'component/admin_footer.php' ?>