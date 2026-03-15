<!-- Sponsor Slider-->
<section id="sponsor-section">

    <div class="swiper mySponsor">
        <div class="swiper-wrapper">
            <?php
            $sql_portfolio = "SELECT * FROM portfolio";
            $stmt_portfolio = $conn->prepare($sql_portfolio);
            $stmt_portfolio->execute();
            $data_Count = $stmt_portfolio->rowCount();

            if ($data_Count < 1) { ?>
                <div class="swiper-slide" style="color:crimson">No Portfolio Found</div>

                <?php
            } else {
                while ($row_portfolio = $stmt_portfolio->fetch(PDO::FETCH_ASSOC)) {

                ?>

                    <div class="swiper-slide"><img src="{{ asset('upload/portfolio/<?php echo $row_portfolio['portfolio_logo'] ?>') }}" alt="<?php echo $row_portfolio['portfolio_name'] ?>" width="85px" height="auto"></div>


            <?php }
            } ?>
        </div>
    </div>
</section>
<!--End of Sponsor SLide -->