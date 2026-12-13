<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>restourent</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <?php include 'lib/common/body.php'; ?>
    <style>

    </style>

</head>

<body>
    <?php include 'lib/common/navbar.php'; ?>
    <!-- <div class="container mt-5">
        <input type="number" id="num1">
        <input type="number" id="num2">
        
        <button type="button" class="btn btn-warning" id="myButton">click me</button>
        <input type="number" readonly id="num3">
    </div>-->
    <div class="container">
        <div class=" mt-5 d-flex justify-content-center align-items-center">
            <div class="glass" style="max-width: 60rem; max-height: 60rem;">
                <h2 class="text-center text-white">SIMPLE CALCULATER</h2>
                <div class="container mt-5">
                    <div class="input-group input-group-lg">

                        <input type="number" class="form-control" id="number1" placeholder="enter number 1">
                        <input type="number" class="form-control" id="number2" placeholder="enter number 2">
                    </div>
                    <div class="oprater-container mt-3 d-flex justify-content-center align-items-center" role="group"
                        aria-label="Calculator operator">
                        <input type="radio" class="btn-check" name="operator" id="operatorAdd" value="+"
                            autocomplete="off">
                        <label class="btn btn-outline-primary" for="operatorAdd" title="Add">+</label>
                        <input type="radio" class="btn-check" name="operator" id="operatorSubtract" value="-"
                            autocomplete="off">
                        <label class="btn btn-outline-primary" for="operatorSubtract" title="Subtract">-</label>
                        <input type="radio" class="btn-check" name="operator" id="operatorDivide" value="/"
                            autocomplete="off">
                        <label class="btn btn-outline-primary" for="operatorDivide" title="Divide">/</label>
                        <input type="radio" class="btn-check" name="operator" id="operatorMultiply" value="*"
                            autocomplete="off">
                        <label class="btn btn-outline-primary" for="operatorMultiply" title="Multiply">*</label>
                        <input type="radio" class="btn-check" name="operator" id="operatorModulo" value="%"
                            autocomplete="off">
                        <label class="btn btn-outline-primary" for="operatorModulo" title="Modulo">%</label>
                        <input type="radio" class="btn-check" name="operator" id="operatorPower" value="**"
                            autocomplete="off">
                        <label class="btn btn-outline-primary" for="operatorPower" title="Power">**</label>
                    </div>
                    <div class="mt-3 d-flex justify-content-center align-items-center">
                        <button type="button" class="btn btn-warning" id="calculateButton">Calculate</button>
                        <div class="container px-3 py-2">
                            <input type="number" readonly id="result" class="form-control">
                        </div>
                        <button type="button" class="btn btn-warning" id="clearButton">Clear</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-1">
                <button type="button" id="actionbtn" class="btn btn-warning">Warning</button>
            </div>

            <div class="card bg-secondary mb-3 ms-5" id="ccard" style="max-width: 20rem;">
                <div class="card-header">Header</div>
                <div class="card-body">
                    <h4 class="card-title">Secondary card title</h4>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                        card's content.</p>
                </div>
            </div>
        </div>
    </div>


    <div class="row g-4 mt-5 mb-5 px-5">
        <div class="col-md-6 col-lg-4">
            <div class="card feature-card h-100 border-0 shadow-lg glass p-2">
                <div class="card-body p-4">
                    <div class="display-5 mb-3">
                        📚
                    </div>

                    <h4 class="card-title fw-bold text-white">
                        Results & Records
                    </h4>

                    <p class="card-text text-muted ">
                        Easily access results and records for
                        your courses, grades,
                        academic records.
                    </p>

                    <a href="" class="btn btn-outline-success">
                        View Records
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card feature-card h-100 border-0 shadow-lg glass p-2">
                <div class="card-body p-4">
                    <div class="display-5 mb-3">
                        📢
                    </div>

                    <h4 class="card-title fw-bold text-white">
                        Announcements
                    </h4>

                    <p class="card-text text-muted ">
                        Stay updated with university announcements,
                        deadlines, notices and important information.
                    </p>

                    <a href="" class="btn btn-outline-success">
                        View Announcements
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card feature-card h-100 border-0 shadow-lg glass p-2">
                <div class="card-body p-4">
                    <div class="display-5 mb-3">
                        💬
                    </div>

                    <h4 class="card-title fw-bold text-white">
                        Communication
                    </h4>

                    <p class="card-text text-muted ">
                        Communicate with lecturers, staff and
                        fellow students through the platform.
                    </p>

                    <a href="" class="btn btn-outline-success">
                        Open Messages
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card feature-card h-100 border-0 shadow-lg glass p-2">
                <div class="card-body p-4">
                    <div class="display-5 mb-3">
                        📅
                    </div>

                    <h4 class="card-title fw-bold text-white">
                        Events
                    </h4>

                    <p class="card-text text-muted ">
                        Find upcoming university events,
                        activities and important academic dates.
                    </p>

                    <a href="" class="btn btn-outline-success">
                        View Events
                    </a>
                </div>
            </div>
        </div>



        <div class="col-md-6 col-lg-4">
            <div class="card feature-card h-100 border-0 shadow-lg glass p-2">
                <div class="card-body p-4">
                    <div class="display-5 mb-3">
                        👤
                    </div>

                    <h4 class="card-title fw-bold text-white">
                        Student Profile
                    </h4>

                    <p class="card-text text-muted">
                        Manage your personal information and
                        keep your student profile updated.
                    </p>

                    <a href="" class="btn btn-outline-success">
                        My Profile
                    </a>
                </div>
            </div>
        </div>



        <div class="col-md-6 col-lg-4">
            <div class="card feature-card h-100 border-0 shadow-lg glass p-2">
                <div class="card-body p-4">
                    <div class="display-5 mb-3">
                        ⚡
                    </div>

                    <h4 class="card-title fw-bold text-white">
                        Student Services
                    </h4>

                    <p class="card-text text-muted">
                        Quickly access different university
                        services from a single platform.
                    </p>

                    <a href="" class="btn btn-outline-success">Explore Services</a>
                </div>
            </div>
        </div>
    </div>




    <?php include 'lib/common/footer.php'; ?>
</body>
<script src="js/jquery.js"></script>
<script src="js/aboutjquery.js"></script>


</html>