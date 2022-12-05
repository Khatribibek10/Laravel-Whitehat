<?php include 'component/admin_header.php' ?>

<section class="main">
<?php include 'component/admin_sidebar.php' ?>
    <div class="main--content">
        <div class="addContact-container">
            <div class="row mt-5">
                <div class="addContact-sec">
                    <h2 class="text-center">Update Portfolio</h2>

                    <?php
                $portfolio_id = $_GET['id'];
                $sql_portfolio_list = "SELECT * FROM portfolio WHERE id = $portfolio_id ";
                $stmt_portfolio_list = $conn->prepare($sql_portfolio_list);
                $stmt_portfolio_list->execute();
                $serial_no = 1;
                while ($row_portfolio = $stmt_portfolio_list->fetch(PDO::FETCH_ASSOC)) {

                ?>
                    <!-- addContact Form -->
                    <form class="updatePortfolio-form" name="updatePortfolio" action="include/updatePortfolio.php"
                        method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $row_portfolio['id'] ?>">
                        <div class="mt-3">
                            <label for="formFile" class="form-label "
                                style="color: rgb(148, 145, 145) ; font-size: 2em;">Upload Portfolio logo<span
                                    class="text-danger" style="font-size: 0.6em;"> (*Only png,jpg &
                                    jpeg.)</span></label>
                            <input class="form-control" value="<?php echo $row_portfolio['portfolio_logo']; ?>"
                                type="file" id="portfolioLogo" name="portfolioLogo"><img
                                src="../upload/portfolio/<?php echo $row_portfolio['portfolio_logo']; ?>" width="150px" autocomplete="off"
                                height="100px">
                        </div>
                        <label for="portfolio_name" class="form_label pt-3"
                            style="color: rgb(148, 145, 145) ; font-size: 2em;">Portfolio Name</label>
                        <input type="text" id="portfolio_name" name="portfolio_name" class="form__input "
                            placeholder="Portfolio" value="<?php echo $row_portfolio['portfolio_name'] ?>" autocomplete="off" required>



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