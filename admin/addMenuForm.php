<?php include 'component/admin_header.php' ?>


<section class="main">
    <?php include 'component/admin_sidebar.php' ?>
    <div class="main--content">
        <div class="addContact-container">
            <div class="row mt-5">
                <div class="addContact-sec">
                    <h2 class="text-center">Add Menu</h2>


                    <!-- addContact Form -->
                    <form class="addMenu-form" name="addMenu" action="include/addMenu.php" method="POST"
                        enctype="multipart/form-data">
                        

                        <label for="menuTitle" class="form-label"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Menu Title</label>
                        <input type="text" id="menuTitle" name="menuTitle" class="form__input" placeholder="Enter Menu Title"
                            required>
                        <label for="urlPath" class="form-label"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Enter Path for URL</label>
                        <input type="text" id="urlPath" name="urlPath" class="form__input"
                            placeholder="Enter Path for URL" required>


                        <div class="form-check">
                            <input type="submit" name="submit" value="Add" class="btn btn-Add">
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>
<!--Main Ended-->


<?php include 'component/admin_footer.php'; ?>