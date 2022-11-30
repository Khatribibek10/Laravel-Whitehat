<?php include 'component/admin_header.php' ?>



<section class="main">
<?php include 'component/admin_sidebar.php' ?>
    <div class="main--content">
        <div class="passwordForm">
            <h2>Change Password</h2>
            <div class="container">
                <form action="include/editProfile.php" method="POST" class="addContact">
                    <input type="password" id="oldpass" name="oldPassword" class="form__input"
                        placeholder="Old Password" required>
                    <input type="password" id="newpass" name="newPassword" class="form__input"
                        placeholder="New Password" required>
                    <input type="password" id="conpass" name="conPassword" class="form__input"
                        placeholder="Confirm Password" required>

                    <div class="form-check">
                        <input type="submit" name="submit-Pass" value="Change" class="btn btn-Add">
                    </div>
                </form>

            </div>
        </div>

        <div class="passwordForm">
            <h2>Update Profile Image </h2>
            <div class="container">
                <form action="include/editProfile.php" method="POST" class="addContact" enctype="multipart/form-data">
                    <?php


                $sql_fetchData = "SELECT * FROM admin ";
                $stmt_fetchData = $conn->prepare($sql_fetchData);
                $stmt_fetchData->execute();
                $result_fetchData = $stmt_fetchData->fetch(PDO::FETCH_ASSOC);
                ?>
                    <div class="mt-3">
                        <label for="formFile" class="form-label"
                            style="color: rgb(148, 145, 145) ; font-size: 1.5em; margin-top: 4px;">Update your Profile
                            <span class="text-danger" style="font-size: 0.8em;"> (*Only png,jpg & jpeg.)</span></label>
                        <input class="form-control" type="file" id="userProfile" name="userProfile" value="">
                    </div>
                    <div class="form-check">
                        <input type="submit" name="submit-image" value="Update" class="btn btn-Add">
                    </div>



                </form>

            </div>
        </div>

        <div class="editUserForm">
            <h2>Edit Details</h2>
            <div class="container">
                <form action="include/editProfile.php" method="POST" class="addContact" enctype="multipart/form-data">
                    <?php
                // $username = $_SESSION['NAME'];
                
                $sql_fetchData = "SELECT * FROM admin ";
                $stmt_fetchData = $conn->prepare($sql_fetchData);
                $stmt_fetchData->execute();
                $result_fetchData = $stmt_fetchData->fetch(PDO::FETCH_ASSOC);
                ?>
                    <input type="text" id="name" name="editFullname" class="form__input"
                        value="<?php echo $result_fetchData['fullname']; ?>" required>
                    <input type="email" id="email" name="editEmail" class="form__input"
                        value="<?php echo $result_fetchData['email']; ?>" required>
                    <input type="mobile" id="mobile" name="editMobileno" class="form__input"
                        value="<?php echo $result_fetchData['contact']; ?>" required>

                    <div class="form-check">
                        <input type="submit" name="submit" value="Update" class="btn btn-Add">
                    </div>
                </form>

            </div>
        </div>
    </div>
</section>


<?php include 'component/admin_footer.php'; ?>