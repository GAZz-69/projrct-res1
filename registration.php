<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <?php include 'lib/common/body.php'; ?>
</head>

<body>
    <?php include 'lib/common/navbar.php'; ?>


    <div class="container d-flex justify-content-center align-items-center py-5">
        <div class="card glass shadow-lg border-0 rounded-4 overflow-hidden w-100" style="max-width: 900px;">
            <div class="row g-0 align-items-stretch">
                <div class="col-md-5 d-none d-md-block">

                    <img src="lib/upload/student.jpg" class="w-100 h-100" style="object-fit: cover; min-height: 650px;"
                        alt="University student">

                </div>

                <div class="col-12 col-md-7">
                    <div class="card-body p-4 p-lg-5">
                        <div class="text-center mb-4">

                            <h2 class="fw-bold">
                                ONE <span class="text-success">UNI</span>
                            </h2>
                            <p class="text-muted mb-1">
                                Create your account
                            </p>
                            <p class="text-secondary small">
                                Join ONE UNI and get started today.
                            </p>

                        </div>

                        <form action="" method="POST" id="registrationForm">
                            <!-- Full Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">
                                    Full Name
                                </label>

                                <input type="text" name="name" class="form-control form-control-lg" id="name"
                                    placeholder="Enter your full name" autocomplete="name">
                                <div class="invalid-feedback" id="nameFeedback"></div>
                            </div>


                            <div class="mb-3">
                                <label for="phone" class="form-label fw-semibold">
                                    Phone Number
                                </label>

                                <input type="tel" name="phone" class="form-control form-control-lg" id="phone"
                                    placeholder="Enter your phone number" autocomplete="tel">
                            </div>


                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    Email Address
                                </label>

                                <input type="email" name="email" class="form-control form-control-lg" id="email"
                                    placeholder="Enter your email address" autocomplete="email">

                                <div class="form-text">
                                    Your email will be used for account communication.
                                </div>
                            </div>



                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">
                                    Password
                                </label>

                                <div class="input-group input-group-lg">

                                    <input type="password" name="password" class="form-control" id="password"
                                        placeholder="Create a password" autocomplete="new-password">

                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        Show
                                    </button>

                                </div>


                                <div class="progress mt-2" style="height: 6px;">
                                    <div id="strengthBar" class="progress-bar" role="progressbar" style="width: 0%;"
                                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>


                                <small id="strengthText" class="text-muted">
                                    Password strength
                                </small>


                                <div class="form-text">
                                    Use at least 8 characters, including uppercase and lowercase
                                    letters, a number, and a special character.
                                </div>

                            </div>


                            <button type="submit" class="btn btn-success btn-lg w-100 rounded-3" id="regbuttn">
                                Create Account
                            </button>

                        </form>

                    </div>
                    <div class="text-center mt-4">

                        <p class="text-muted mb-0">
                            Already have an account?
                            <a href="login.php" class="text-success fw-semibold text-decoration-none">
                                Login here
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


    <?php include 'lib/common/footer.php'; ?>
    <script>
        $(document).ready(function () {
            // SHOW / HIDE PASSWORD
            $("#togglePassword").on("click", function () {
                var password = $("#password");

                if (password.attr("type") === "password") {
                    password.attr("type", "text");
                    $(this).text("Hide");
                } else {
                    password.attr("type", "password");
                    $(this).text("Show");
                }
            });

            // PASSWORD STRENGTH CHECKER
            var strengthBar = $("#strengthBar");
            var strengthText = $("#strengthText");
            var levels = [{
                    text: "Password strength",
                    width: "0%",
                    color: "",
                    textColor: "text-muted"
                },
                {
                    text: "Very weak",
                    width: "20%",
                    color: "bg-danger",
                    textColor: "text-danger"
                },
                {
                    text: "Weak",
                    width: "40%",
                    color: "bg-danger",
                    textColor: "text-danger"
                },
                {
                    text: "Fair",
                    width: "60%",
                    color: "bg-warning",
                    textColor: "text-warning"
                },
                {
                    text: "Good",
                    width: "80%",
                    color: "bg-info",
                    textColor: "text-info"
                },
                {
                    text: "Strong",
                    width: "100%",
                    color: "bg-success",
                    textColor: "text-success"
                }
            ];

            $("#password").on("input", function () {
                var value = $(this).val();
                var score = 0;

                if (value.length >= 8) score++;
                if (/[a-z]/.test(value)) score++;
                if (/[A-Z]/.test(value)) score++;
                if (/[0-9]/.test(value)) score++;
                if (/[^a-zA-Z0-9]/.test(value)) score++;

                var level = value.length === 0 ? levels[0] : levels[score];

                strengthBar.css("width", level.width);
                strengthBar.attr("class", "progress-bar " + level.color);
                strengthBar.attr("aria-valuenow", parseInt(level.width, 10));
                strengthText.text(level.text);
                strengthText.attr("class", level.textColor);
            });


            $("#registrationForm").on("submit", function (event) {

                event.preventDefault();

                let name = $("#name").val().trim();
                let phone = $("#phone").val().trim();
                let email = $("#email").val().trim();
                let password = $("#password").val().trim();

                let error = 0;
                // name validation
                if (name == "") {
                    $("#name").attr("class", "form-control custom-input is-invalid");

                    $("#nameFeedback").text("Please enter your full name.").addClass("d-block");
                    error++;
                } else if (name.trim().split(/\s+/).length < 2) {
                    $("#name").attr("class", "form-control custom-input is-invalid");
                    $("#nameFeedback").text("Please enter your first and last name.").addClass("d-block");
                    error++;

                } else {
                    $("#name").attr("class", "form-control custom-input is-valid");
                    $("#nameFeedback").text("").removeClass("d-block");
                }
                // password validation
                if (password == "") {
                    $("#password").attr("class", "form-control custom-input is-invalid");
                    $("#passwordFeedback").text("Please enter a password.");
                    error++;
                } else {
                    $("#password").attr("class", "form-control custom-input is-valid");

                }
                // phone validation
                if (phone == "") {
                    $("#phone").attr("class", "form-control custom-input is-invalid");
                    $("#phoneFeedback").text("Please enter a phone number.");
                    error++;
                } else {
                    $("#phone").attr("class", "form-control custom-input is-valid");
                }
                if (!/^(077|071|075|074|078)\d{7}$/.test(phone)) {
                    $("#phone").attr("class", "form-control custom-input is-invalid");
                    error++;

                } else {
                    $("#phone").attr("class", "form-control custom-input is-valid");
                }
                // email validation
                if (email == "") {
                    $("#email").attr("class", "form-control custom-input is-invalid");
                    error++;

                } else {
                    $("#email").attr("class", "form-control custom-input is-valid");
                }
                if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) == false) {
                    $("#email").attr("class", "form-control custom-input is-invalid");
                    error++;

                } else {
                    $("#email").attr("class", "form-control custom-input is-valid");
                }

                if (error == 0) {
                    $.ajax({
                        url: "lib/routes/user/registeruser.php",
                        type: "POST", //send data to jqury 
                        data: {
                            name: name,
                            phone: phone,
                            email: email,
                            password: password
                        },
                        //dataType: "json",
                        success: function (response) {
                            Swal.fire("submit successful!");
                        },
                        error: function (response) {
                            Swal.fire("submit failed!");
                        }


                    })
                }

            })

        });
    </script>
</body>

</html>