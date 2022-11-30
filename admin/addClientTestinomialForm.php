<?php include 'component/admin_header.php' ?>


<!--Main-->
<section class="main">
    <?php include 'component/admin_sidebar.php' ?>
    <div class="main--content">
        <div class="addContact-container">
            <div class="row mt-5">
                <div class="addContact-sec">
                    <h2 class="text-center">Add Client Testinomial</h2>


                    <!-- addContact Form -->
                    <form class="testinomial-form" name="addTestinomial" action="include/addClientTestinomial.php"
                        method="POST" enctype="multipart/form-data">
                        <div class="mt-3">
                            <label for="formFile" class="form-label "
                                style="color: rgb(148, 145, 145) ; font-size: 2em;">Upload Client Image<span
                                    class="text-danger" style="font-size: 0.6em;"> (*Only png,jpg &
                                    jpeg.)</span></label>
                            <input class="form-control pb-3" type="file" id="client_image" name="client_image">
                        </div>
                        <label for="client_name" class="form_label pt-3"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Client Name</label>
                        <input type="text" id="client_name" name="client_name" class="form__input "
                            placeholder="Client Name" required>

                        <label for="client_degisnation" class="form_label pt-3"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Client Degisnation</label>
                        <input type="text" id="client_degisnation" name="client_degisnation" class="form__input "
                            placeholder="Client Degisnation" required>

                        <label for="client_name" class="form_label pt-3"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Client Say</label>
                        <textarea class="form-control mb-2" name="client_say" placeholder="Enter Client Message Here"
                            id="client_say" required></textarea>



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