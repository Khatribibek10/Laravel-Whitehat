<?php include 'component/admin_header.php' ?>


<!--Main-->
<section class="main">
<?php include 'component/admin_sidebar.php' ?>
    <div class="main--content">
        <div class="addContact-container">
            <div class="row mt-5">
                <div class="addContact-sec">
                    <h2 class="text-center">Add Team</h2>


                    <!-- addContact Form -->
                    <form class="addTeam-form" name="addTeam" action="include/addTeam.php" method="POST"
                        enctype="multipart/form-data">
                        <div class="mt-3">
                            <label for="formFile" class="form-label"
                                style="color: rgb(148, 145, 145) ; font-size: 2em;">Upload Profile Picture<span
                                    class="text-danger" style="font-size: 0.6em;"> (*Only png,jpg &
                                    jpeg.)</span></label>
                            <input class="form-control" type="file" id="memberProfile" name="memberProfile">
                        </div>
                        <input type="text" id="name" name="name" class="form__input" placeholder="Fullname" autocomplete="off" required>
                        <input type="text" id="degisnation" name="degisnation" class="form__input"
                            placeholder="degisnation" autocomplete="off" required>
                        <input type="date" id="joined_date" autocomplete="off" name="joined_date" class="form__input"
                            placeholder="joined date" required>
                        <input type="text" id="facebooklinks" autocomplete="off" name="facebooklinks" class="form__input"
                            placeholder="Facebook links" >
                        <input type="text" id="twitterLink" autocomplete="off" name="twitterlink" class="form__input"
                            placeholder="Twitter links" >
                        <input type="text" id="instagramlink" autocomplete="off" name="instagramlink" class="form__input"
                            placeholder="Instagram links" >
                        <input type="text" id="linkdinlink" autocomplete="off" name="linkdinlink" class="form__input"
                            placeholder="Linkdin links" >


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