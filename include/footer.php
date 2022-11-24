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
        <span class="text-white">Jyoti Bhawan, Kanti Path, Kathmandu 44600</span><br>

        <i class="bi bi-envelope text-white"></i>
        <span class="text-white">whitehateventsandphotography@gmail.com</span>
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
            <form>
                <div class="form-group">
                    <input type="text" class="form-control mb-2" id="inputEmail" aria-describedby="inputName"
                        placeholder="Enter your name">
                </div>
                <div class="form-group">
                    <input type="email" class="form-control mb-2" id="inputEmail" aria-describedby="inputEmail"
                        placeholder="Email">
                </div>
                <div class="form-group">

                    <textarea class="form-control mb-2" placeholder="Enter Your Message Here"
                        id="messageArea"></textarea>
                </div>
                <button type="submit" class="btn btn-light float-end mb-3">Submit</button>
            </form>

        </div>

    </div>

    <div class="copyright-footer col-12 ">
        <p class="reserved-tag text-white text-center mt-2">&#169; 2022 | All Right Reserved</p>

    </div>
</div>
<!-- Footer End -->

 <!-- javascript jquery and bootstrap cdn  -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3"
    crossorigin="anonymous"></script>
 <!-- javascript jquery and bootstrap cdn ends  -->

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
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