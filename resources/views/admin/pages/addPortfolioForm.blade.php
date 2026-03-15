<?php include 'component/admin_header.php' ?>



<!--Main-->
<section class="main">
    <?php include 'component/admin_sidebar.php' ?>
    <div class="main--content">
        <div class="addContact-container">
            <div class="row mt-5">
                <div class="addContact-sec">
                    <h2 class="text-center">Add Portfolio</h2>


                    <!-- addContact Form -->
                    <form class="addPortfolio-form" name="addPortfolio" action="include/addPortfolio.php" method="POST"
                        enctype="multipart/form-data">
                        <div class="mt-3">
                            <label for="formFile" class="form-label "
                                style="color: rgb(148, 145, 145) ; font-size: 2em;">Upload Portfolio logo<span
                                    class="text-danger" style="font-size: 0.6em;"> (*Only png,jpg &
                                    jpeg.)</span></label>
                            <input class="form-control pb-3" type="file" id="portfolioLogo" name="portfolioLogo" required>
                        </div>
                        <label for="portfolio_name" class="form_label pt-3"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Portfolio Name</label>
                        <input type="text" id="portfolio_name" name="portfolio_name" class="form__input " autocomplete="off"
                            placeholder="Portfolio Name" required>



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

<?php include 'component/admin_footer.php' ?>