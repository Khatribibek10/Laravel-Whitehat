<?php include 'include/navbar.php'; ?>
<?php include 'include/pagesBanner.php'; 
// session_start();
?>
<!--Contact Form-->
<!--contact-form-container------------------->
<section id="contact">
    <div class=" container mt-5 mb-5">
        <div class="row justify-content-between" style="width: 85%;">
            <div class="contact-form col-md-5 col-12 pt-5 mb-4 ">
                <p class="h5" style="text-align:center;font-size: 2rem;"> Get in touch</p>
                <h2 class="line"></h2>
                <p>Our team would love to hear you!</p>

                <form name="contact_form" method="post" action="component/contactpage_form.php">
                <?php 
                            $Msg = "";
                            if(isset($_GET['error']))
                            {
                                $Msg = " Failed to Send Message ";
                                echo '<div class="alert alert-danger">'.$Msg.'</div>';
                            }

                            if(isset($_GET['success']))
                            {
                                $Msg = " Your Message Has Been Sent ";
                                echo '<div class="alert alert-success">'.$Msg.'</div>';
                            }
                        
                        ?>
                    <div class="row justify-content-between">
                        <div class="col-5">
                            <div class="mb-3">
                                <label for="inputFirstName" class="form-label ">First Name</label>
                                <input type="text" class="form-control" name="firstName" id="inputFirstName" aria-describedby="firstNameHelp">
                            </div>
                        </div>
                        <div class="col-5">
                            <div class="mb-3">
                                <label for="inputLastName" class="form-label ">Last Name</label>
                                <input type="text" class="form-control" name="lastName" id="inputLastName" aria-describedby="lastNameHelp">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email address</label>
                        <input type="email" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp">
                    </div>
                    <div class="mb-3">
                        <label for="inputPhoneNumber" class="form-label">Phone Number</label>
                        <input type="text" maxlength="10" class="form-control" name="number" id="inputPhoneNumber">
                    </div>
                    <div class="mb-3">
                        <label for="inputMessage" class="form-label">Message</label>
                        <textarea class="form-control mb-2" name="message" placeholder="Enter Your Message Here" id="messageArea"></textarea>
                    </div>

                    <button type="submit" class="submit-button btn btn-secondary col-md-12 col-10" name="send">Send</button>
                </form>


            </div>
            <div class="vertical col-md-1 d-none d-md-block mt-4"></div>
            <div class="box col-md-5  pt-5">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.205014280057!2d85.31252411490154!3d27.710955682790363!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb1901f44eed09%3A0x275893cc2b955573!2sWhite%20Hat!5e0!3m2!1sen!2snp!4v1668674022070!5m2!1sen!2snp" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

        </div>

    </div>
</section>
<!--Contact Form End-->

<?php include 'include/workBanner.php'; ?>
<?php include 'include/footer.php'; ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>