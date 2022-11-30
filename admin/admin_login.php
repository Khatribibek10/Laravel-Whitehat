<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->

    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css " rel="stylesheet " id="bootstrap-css ">
    <link rel="stylesheet" href="admin_css/admin_login.css">
    <title>Admin Login Page</title>

</head>

<body id="main">
    <!-- HeaderLogo Started -->
    <div class="container-fluid text-center p-3 top">
        <a href="index.html">
            <h3>WHITE HAT EVENTS AND PHOTOGRAPHY </h3>
        </a>
    </div>
    <!-- HeaderLogo Ended -->
    <section class="login-block">
        <div class="container">
            <div class="row">
                <div class="col-md-5 banner-sec">
                    <img class="loginImg" src="../assets/images/loginImage.png" alt="Login Image">
                </div>
                <div class="col-md-7 login-sec">
                    <h2 class="text-center">Admin Login</h2>

                    <form class="login-form" name="loginForm" action="component/admin_loginAuth.php" method="POST">
                        <input type="text" id="user" name="username" id="username" class="form__input"
                            placeholder="Username">
                        <input type="password" id="pass" name="password" id="password" class="form__input"
                            placeholder="Password">

                        <!-- <a href="#"><label style="float: right;"><u>Forgot Password?</u></label></a> -->

                        <div class="form-check">
                            <input type="submit" name="submit" value="Login" class="btn btn-login">
                        </div>

                    </form>
                    <div class=" text-center account">
                        <!-- <span>Forget Password <a href="#"><Label style="color: #2ccd59;"><u>click here</u></Label></a> -->
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </section>



</body>

</html>