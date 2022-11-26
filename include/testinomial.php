 <!--Client Testinomial-->

 <section id="clientSwiper">
     <!-- Swiper -->
     <div class="swiper myClient">
         <h2 class="text-center">Our Client Testinomials</h2>
         <h1 class="line"></h1>
         <div class="swiper-wrapper">

             <?php
                $sql_client_testinomail = "SELECT * FROM client_testinomials";
                $stmt_client_testinomail = $conn->prepare($sql_client_testinomail);
                $stmt_client_testinomail->execute();
                $data_Count = $stmt_client_testinomail->rowCount();

                if ($data_Count < 1) { ?>
                 <div class="swiper-slide" style="color:crimson">No Client Testinomial Found</div>

                 <?php
                } else {
                    while ($row_client = $stmt_client_testinomail->fetch(PDO::FETCH_ASSOC)) {

                    ?>

                     <div class="swiper-slide">
                         <div class="testinomialBox">
                             <img src="assets/images/quote.png" class="quote" alt="quote" style="width: 100px;">
                             <div class="content d-flex justify-content-between flex-column">
                                 <p>
                                     <?php echo $row_client['client_say'] ?>
                                 </p>
                                 <div class="details">
                                     <div class="imgBx">
                                         <img src="upload/client/<?php echo $row_client['client_image'] ?>" alt="<?php echo $row_client['client_name'] ?>" width="100%" height="100%">
                                     </div>
                                     <h3 style="font-size: 0.9em;">
                                         <?php echo $row_client['client_name'] ?><br><span style="font-size: 0.8em;">
                                             <?php echo $row_client['client_degisnation'] ?>
                                         </span>
                                     </h3>
                                 </div>
                             </div>
                         </div>
                     </div>
             <?php
                    }
                }
                ?>

         </div>
         <div class="swiper-button-next"></div>
         <div class="swiper-button-prev"></div>
     </div>
 </section>
 <!--End of Client Testinomial-->