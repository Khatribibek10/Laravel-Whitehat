<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous" />

    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css " rel="stylesheet " id="bootstrap-css ">
    <link rel="stylesheet" href="{{ asset('admin_css') }}/admin_login.css">
    <title>Admin Login Page</title>

</head>

<body>
    <!-- HeaderLogo Started
    <div class="container-fluid text-center p-3 top">
        <a href="index.html">
            <h3>WHITE HAT EVENTS AND PHOTOGRAPHY </h3>
        </a>
    </div> -->
    <!-- HeaderLogo Ended -->
    <section class="vh-100 bg-light">
        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                    <div class="card shadow-2-strong border-0">
                        
                        <div class="card-body p-5 text-center" style="background-color: #666666">
                        <img src="../{{ asset('admin_assets/') }}images/whevents and photography.png"  class="img-fluid admin-logo" alt="">
                            <h3 class="mb-5 text-white">Admin Login</h3>
                            <form action="component/admin_loginAuth.php" method="post">
                                <?php include 'include/messagebox.php' ?>
                                <div class="form-outline mb-4">
                                    <input type="text" id="username" name="username" class="form-control form-control" autocomplete="off"
                                        placeholder="Username" />
                                </div>

                                <div class="form-outline mb-4">
                                    <input type="password" id="password" name="password" autocomplete="off"
                                        class="form-control form-control" placeholder="Password" />
                                </div>

                                <button class="btn btn- btn btn-block" name="submit" style="background-color: #ffffff"
                                    type="submit">
                                    Login
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/{{ asset('admin_js/') }}bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
        crossorigin="anonymous"></script>

</body>

</html>