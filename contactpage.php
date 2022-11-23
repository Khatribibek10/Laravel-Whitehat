<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact</title>

    <!--external css-->
    <link rel="stylesheet" href="css/pages/contactpage.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/happyclient.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/line.css">
    <link rel="stylesheet" href="css/shortBanner.css">

    <!--external css-->

    <!--bootstrap-cdn-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <!--bootstrap-cdn-->

    <!--bootstrap-icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
    <!--bootstrap-icons-->

    <!--link-stylesheet----------->
    <link rel="stylesheet" type="text/css" href="css/style.css" />
    <!--using-fontAwesome------------>
    <script src="https://kit.fontawesome.com/c8e4d183c2.js" crossorigin="anonymous"></script>

</head>

<body>

<?php include 'include/navbar.php'; ?>
<?php include 'include/pagesBanner.php'; ?>

    <!--Contact Form-->
    <!--contact-form-container------------------->
    <section id="contact">
        <div class=" container mt-5 mb-5">
            <div class="row justify-content-between">
                <div class="contact-form col-md-5 col-12 pt-5 mb-4 ">
                    <p class="h5" style="text-align:center;font-size: 2rem;"> Get in touch</p>
                    <h2 class="line"></h2>
                    <p>Our team would love to hear you!</p>

                    <form>
                        <div class="row justify-content-between">
                            <div class="col-5">
                                <div class="mb-3">
                                    <label for="inputFirstName" class="form-label ">First Name</label>
                                    <input type="text" class="form-control" id="inputFirstName" aria-describedby="firstNameHelp">
                                </div>
                            </div>
                            <div class="col-5">
                                <div class="mb-3">
                                    <label for="inputLastName" class="form-label ">Last Name</label>
                                    <input type="text" class="form-control" id="inputLastName" aria-describedby="lastNameHelp">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                            <label for="inputPhoneNumber" class="form-label">Phone Number</label>
                            <input type="text" maxlength="10" class="form-control" id="inputPhoneNumber">
                        </div>
                        <div class="mb-3">
                            <label for="inputMessage" class="form-label">Message</label>
                            <textarea class="form-control mb-2" placeholder="Enter Your Message Here" id="messageArea"></textarea>
                        </div>

                        <button type="submit" class="submit-button btn btn-secondary col-md-12 col-10">Send</button>
                    </form>


                </div>
                <div class="vertical col-md-1 d-none d-md-block mt-4"></div>
                <div class="box col-md-5  pt-5">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.205014280057!2d85.31252411490154!3d27.710955682790363!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb1901f44eed09%3A0x275893cc2b955573!2sWhite%20Hat!5e0!3m2!1sen!2snp!4v1668674022070!5m2!1sen!2snp"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

            </div>

        </div>
    </section>
    <!--Contact Form End-->
   
<?php include 'include/workBanner.php'; ?>
<?php include 'include/footer.php'; ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
