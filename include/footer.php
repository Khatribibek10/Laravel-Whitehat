 <!-- Footer -->
 <div class="row justify-content-evenly bg-black pt-4">

     <div class="col-md-2 col-10">
         <img class="img-fluid" src="assets/images/whevents and photography.png" alt="logo">
     </div>


     <div class="col-md-1  d-none d-lg-block">
         <h2 class="text-white" style="font-size: 1.5em;"> Links</h2>
         <?php
            $conn = OpenConn();
            $result = $conn->prepare("SELECT * FROM menu");
            $result->execute();
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            ?>
             <a class="text-decoration-none text-white pb-2" href="" <?php echo $row['url']; ?>">
                 <?php echo $row['title']; ?>
             </a><br>
         <?php } ?>

     </div>

     <div class="visit-us col-md-3 col-10 ">
         <h2 class="text-white" style="font-size: 1.5em;"> Visit us</h2>
         <i class="bi bi-geo-alt text-white"></i>
         <span class="text-white" style="font-size: 0.9em;">Jyoti Bhawan, Kanti Path, Kathmandu 44600</span><br>

         <i class="bi bi-envelope text-white"></i>
         <span class="text-white" style="font-size: 0.9em;">whitehateventsandphotography@gmail.com</span>
     </div>

     <div class="col-md-3 d-none d-md-block ">
         <div>
             <div class="float-start">
                 <h2 class="text-white" style="font-size: 1.5em;"> Contact Us</h2>
             </div>
             <div class="social-icons float-end">
                 <a class="text-decoration-none ms-3" href="#">
                     <i class="bi bi-instagram text-danger"></i>
                 </a>
                 <a class="text-decoration-none ms-3" href="#">
                     <i class="bi bi-facebook text-light"></i>
                 </a>

                 <a class="text-decoration-none ms-3" href="#">
                     <i class="bi bi-twitter text-primary"></i>
                 </a>



             </div>
         </div>
         <div>
             <form name="contact_form_footer" method="post" action="">
                 <div class="form-group">
                     <input type="text" class="form-control mb-2" name="fullName" id="inputEmail" aria-describedby="inputName" placeholder="Enter your name" required>
                 </div>
                 <div class="form-group">
                     <input type="email" class="form-control mb-2" name="email" id="inputEmail" aria-describedby="inputEmail" placeholder="Email" required>
                 </div>
                 <div class="form-group">
                     <textarea class="form-control mb-2" name="message" placeholder="Enter Your Message Here" id="messageArea" required></textarea>
                 </div>
                 <button type="submit" name="contact_submit" class="btn btn-light float-end mb-3">Submit</button>
                 <?php
                    use PHPMailer\PHPMailer\PHPMailer;
                    require_once 'component/phpmailer/Exception.php';
                    require_once 'component/phpmailer/PHPMailer.php';
                    require_once 'component/phpmailer/SMTP.php';
                    $mail = new PHPMailer(true);

                    if(isset($_POST['contact_submit'])) {
                        $name = $_POST['fullName'];
                        $email = $_POST['email'];
                        $message = $_POST['message'];

                        try {
                            $mail->isSMTP();
                            $mail->Host = 'smtp.gmail.com';
                            $mail->SMTPAuth = true;
                            $mail->Username = 'veevekmgr9@gmail.com'; // Gmail address which you want to use as SMTP server
                            $mail->Password = 'hbsygekiizilzvfb'; // Gmail address Password
                            $mail->SMTPSecure = 'tls';
                            $mail->Port = '587';

                            $mail->setFrom('veevekmgr9@gmail.com'); // Gmail address which you used as SMTP server
                            $mail->addAddress('veevekmgr9@gmail.com'); // Email address where you want to receive emails (you can use any of your gmail address including the gmail address which you used as SMTP server)

                            $mail->isHTML(true);
                            $mail->Subject = 'Message Received (WhiteHat)';
                            $mail->Body = "<h3>Name : $name <br>Email: $email <br>Message : $message</h3>";

                            $mail->send();
                            //echo $pages_from_contact;
                            echo '<script>alert("We have received your mail.We will contact you shortly.");</script>';
                            echo '<script> if ( window.history.replaceState ) {
                                    window.history.replaceState( null, null, window.location.href );
                                    } </script>';
                            $curContactPageName = substr($_SERVER["SCRIPT_NAME"], strrpos($_SERVER["SCRIPT_NAME"], "/") + 1);
                           ?>
<script>
    window.location.href= $curContactPageName;
    </script>
                            
                            <?php
                        } catch (Exception $e) {
                            //echo $e->getMessage();
                        }
                    }
                    ?>
             </form>
         </div>
     </div>

     <div class="copyright-footer col-12 ">
         <p class="reserved-tag text-white text-center mt-2">&#169; 2022 | All Right Reserved</p>

     </div>
 </div>
 <!-- Footer End -->


 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
 <!-- Swiper JS -->
 <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
 
 <script src="js/video.js"></script>
 <!-- Client Testinomial Slider Script -->
 <script>
     var swiper = new Swiper(".myClient", {
         effect: "coverflow",
         grabCursor: true,
         centeredSlides: true,
         slidesPerView: "auto",
         coverflowEffect: {
             rotate: 0,
             stretch: -15,
             depth: 80,
             modifier: 3,
             slideShadows: true,
         },
         navigation: {
             nextEl: ".swiper-button-next",
             prevEl: ".swiper-button-prev",
         },
         autoplay: {
             delay: 6000,
             disableOnInteraction: false,
         },
         loop: true,
     });
 </script>
 <!-- End of Client Testinomial Slider Script -->

 <!--Sponsor Slider Script -->
 <script>
     var sponsor = new Swiper(".mySponsor", {
         slidesPerView: 4,
         spaceBetween: 20,
         freeMode: true,
         autoplay: {
             delay: 500,
             disableOnInteraction: false,
         },
         loop: true,
     });
 </script>
 <!-- End of Sponsor Slider Script -->

 </body>

 </html>