<?php
include "header.php";
?>
<main>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Car Wash Booking</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body class="bg-secondary-subtle">
        <?php include "navbar.php" ?>
        <div class="container d-flex align-items-center  py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <div class="card shadow-lg border-0 rounded-4">

                        <div class="card-header bg-primary text-white text-center ">
                            <h3 class="mb-0">
                                <i class="bi bi-car-front-fill"></i> Car Wash Booking
                            </h3>
                        </div>

                        <div class="card-body  p-4">
                            <form action="insert.php" method="POST">

                                <div class="row g-5">

                                    <div class="col-md-6">
                                        <h6>FULL NAME</h6>
                                        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                                    </div>

                                    <div class="col-md-6">
                                        <h6>Email</h6>
                                        <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                                    </div>

                                    <div class="col-md-6">
                                        <h6>Mob Number</h6>
                                        <input type="tel" name="mobile" class="form-control" placeholder="Mobile Number" required>
                                    </div>

                                    <div class="col-md-6">
                                        <h6>Car Number</h6>
                                        <input type="text" name="carnum" class="form-control" placeholder="Car Number" required>
                                    </div>

                                    <div class="col-md-6">
                                        <h6>Car Model</h6>
                                        <input type="text" name="carmodel" class="form-control" placeholder="Car Model" required>
                                    </div>

                                    <div class="col-md-6">
                                        <h6>Service</h6>
                                        <select name="booking" class="form-select" required>
                                            <option value="">Select Service</option>
                                            <option>Basic Wash</option>
                                            <option>Premium Wash</option>
                                            <option>Interior Cleaning</option>
                                            <option>Full Detailing</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <h6>Pickup Location</h6>
                                        <input type="text" name="pickuploc" class="form-control" placeholder="Pickup Location" required>
                                    </div>

                                    <div class="col-md-6">
                                        <h6>Drop Location </h6>
                                        <input type="text" name="droploc" class="form-control" placeholder="Drop Location" required>
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                                            <i class="bi bi-check-circle"></i> Book Now
                                        </button>
                                    </div>

                                </div>

                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    </body>

    </html>
</main>
<?php
include "footer.php.php";
?>