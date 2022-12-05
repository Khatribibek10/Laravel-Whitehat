<?php include 'component/admin_header.php' ?>

<section class="main">
<?php include 'component/admin_sidebar.php' ?>
        <div class="main--content">
            <div class="addContact-container">
                <div class="row mt-5">
                    <div class="addContact-sec">
                        <h2 class="text-center">Update Client Testinomial</h2>

                        <?php
                        $client_id = $_GET['id'];
                        $sql_testinomial_list = "SELECT * FROM client_testinomials WHERE id = $client_id ";
                        $stmt_testinomial_list = $conn->prepare($sql_testinomial_list);
                        $stmt_testinomial_list->execute();
                        $serial_no = 1;
                        while ($row_client = $stmt_testinomial_list->fetch(PDO::FETCH_ASSOC)) {

                        ?>
                        <!-- update client testinomial Form -->
                        <form class="updatePortfolio-form" name="updatePortfolio"
                            action="include/updateClientTestinomial.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $row_client['id'] ?>">
                            <div class="mt-3">
                                <label for="formFile" class="form-label "
                                    style="color: rgb(148, 145, 145) ; font-size: 2em;">Upload Client Photo<span
                                        class="text-danger" style="font-size: 0.6em;"> (*Only png,jpg &
                                        jpeg.)</span></label>
                                <input class="form-control" value="<?php echo $row_client['client_image']; ?>"
                                    type="file" id="client_image" name="client_image"><img
                                    src="../upload/client/<?php echo $row_client['client_image']; ?>" width="150px" autocomplete="off"
                                    height="100px">
                            </div>
                            <label for="client_name" class="form_label pt-3"
                                style="color: rgb(148, 145, 145) ; font-size: 2em;">Client Name</label>

                            <input type="text" id="client_name" name="client_name" class="form__input "
                                placeholder="Client Name" value="<?php echo $row_client['client_name'] ?>" autocomplete="off"
                                required>

                            <label for="client_degisnation" class="form_label pt-3"
                                style="color: rgb(148, 145, 145) ; font-size: 2em;">Client Degisnation</label>

                            <input type="text" id="client_degisnation" name="client_degisnation" class="form__input "
                                placeholder="Client Degisnation" value="<?php echo $row_client['client_degisnation'] ?>" autocomplete="off"
                                required>

                            <label for="client_name" class="form_label pt-3"
                                style="color: rgb(148, 145, 145) ; font-size: 2em;">Client Say</label>
                            <textarea class="form-control mb-2" name="client_say" id="client_say" autocomplete="off"
                                required><?php echo $row_client['client_say'] ?></textarea>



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

<?php include 'component/admin_footer.php'; ?>