<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <?php include 'lib/common/body.php'; ?>
</head>

<body>
    <?php include 'lib/common/navbar.php'; ?>


    <div class="container d-flex justify-content-center align-items-center py-5">
        <div class="card glass shadow-lg border-0 rounded-4 overflow-hidden w-100" style="max-width: 900px;">
            <div class="row g-0 align-items-stretch">


                <div class="col-md-5 d-none d-md-block">
                    <img src="lib/upload/student.jpg" class="w-100 h-100" style="object-fit: cover; min-height: 600px;"
                        alt="University student">
                </div>


                <div class="col-12 col-md-7">
                    <div class="card-body p-4 p-lg-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold">
                                ONE <span class="text-success">UNI</span>
                            </h2>

                            <p class="text-muted mb-1">
                                Welcome back!
                            </p>

                            <p class="text-secondary small">
                                Sign in to access your student account.
                            </p>
                        </div>

                        <form action="" method="POST">

                            <div class="mb-3">

                                <label for="loginID" class="form-label fw-semibold">
                                    Student ID or Email Address
                                </label>

                                <input type="text" name="loginID" class="form-control form-control-lg" id="loginID"
                                    placeholder="Enter your Student ID or email" autocomplete="username" required>

                            </div>

                            <div class="mb-2">

                                <label for="password" class="form-label fw-semibold">
                                    Password
                                </label>
                                <input type="password" name="password" class="form-control form-control-lg"
                                    id="password" placeholder="Enter your password" autocomplete="current-password"
                                    required>

                            </div>

                            <div class="form-check mb-3 d-flex justify-content-between align-items-center">
                                <div>                                    
                                    <input class="form-check-input" type="checkbox" name="remember_me" id="rememberMe"
                                        value="1">
                                    <label class="form-check-label" for="rememberMe">
                                        Remember Me
                                    </label>
                                </div>    
                                
                                <a href="forgot_password.php" class="text-success text-decoration-none small">
                                    Forgot Password?
                                </a>
                            </div>


                            <button type="submit" class="btn btn-success btn-lg w-100 rounded-3">
                                Login
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="text-muted mb-0">
                                Don't have an account?
                                <a href="registration.php" class="text-success fw-semibold text-decoration-none">
                                    Register here
                                </a>
                            </p>
                        </div>

                        <hr class="my-4">

                        <p class="text-center text-muted small mb-0">
                            © 2026 ONE UNI. All rights reserved.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include 'lib/common/footer.php'; ?>
</body>


</html>