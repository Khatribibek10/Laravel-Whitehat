<?php include 'component/admin_header.php' ?>


<section class="main">
<?php include 'component/admin_sidebar.php' ?>
<div class="main--content">
    <div class="addContact-container">
        <div class="row mt-5">
            <div class="addContact-sec">
                <h2 class="text-center">Update Team</h2>

                <?php
                        $team_id = $_GET['id'];
                        $sql_member_list = "SELECT * FROM team_members WHERE id = $team_id ";
                        $stmt_member_list = $conn->prepare($sql_member_list);
                        $stmt_member_list->execute();
                        $serial_no = 1;
                        while ($row_member = $stmt_member_list->fetch(PDO::FETCH_ASSOC)) {

                        ?>


                <!-- updateTeam Form -->
                <form class="updateTeam-form" name="updateTeam" action="include/updateTeam.php" method="POST"
                    enctype="multipart/form-data">
                    <input type="hidden" value="<?php echo $row_member['id'] ?>" name="id">

                    <div class="mt-3">
                        <label for="formFile" class="form-label"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Upload Profile Picture<span
                                class="text-danger" style="font-size: 0.6em;"> (*Only png,jpg &
                                jpeg.)</span></label>
                        <input class="form-control" value="<?php echo $row_member['image']; ?>" type="file"
                            id="memberProfile" name="memberProfile"><img
                            src="../upload/team/<?php echo $row_member['image']; ?>" width="150px" height="100px" autocomplete="off">
                    </div>
                    <input type="text" id="name" value="<?php echo $row_member['name']; ?>" name="name"
                        class="form__input" placeholder="Fullname" autocomplete="off" required>
                    <input type="text" id="degisnation" value="<?php echo $row_member['degisnation']; ?>"
                        name="degisnation" class="form__input" autocomplete="off" placeholder="degisnation" required>
                    <input type="date" id="joined_date" value="<?php echo $row_member['joined_date']; ?>"
                        name="joined_date" class="form__input" autocomplete="off"  placeholder="joined date" required>
                    <input type="text" id="facebooklinks" value="<?php echo $row_member['facebook_link']; ?>"
                        name="facebooklinks" class="form__input" autocomplete="off" placeholder="Facebook links" required>
                    <input type="text" id="twitterLink" name="twitterlink"
                        value="<?php echo $row_member['twitter_link']; ?>" autocomplete="off" class="form__input"
                        placeholder="Twitter links" required>
                    <input type="text" id="instagramlink" name="instagramlink"
                        value="<?php echo $row_member['instagram_link']; ?>" autocomplete="off" class="form__input"
                        placeholder="Instagram links" required>
                    <input type="text" id="linkdinlink" name="linkdinlink"
                        value="<?php echo $row_member['linkdin_link']; ?>" autocomplete="off" class="form__input"
                        placeholder="Linkdin links" required>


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