<?php
include "conn.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $mobile  = $_POST['mobile'];
    $pickuploc = $_POST['pickuploc'];
    $droploc   = $_POST['droploc'];
    $carnum   = $_POST['carnum'];
    $carmodel   = $_POST['carmodel'];
    $booking   = $_POST['booking'];


    $sql = "INSERT INTO form (name,email,mobile,pickuploc,droploc,carnum,carmodel,booking)
    VALUES ('$name','$email','$mobile','$pickuploc','$droploc','$carnum','$carmodel','$booking')";
    $result = $conn->query($sql);

    if ($result) {
        // echo "Data instert success";
        header('location:showbooking.php');
    } else {
        die(mysqli_error($conn));
    }
}

include "header.php";
?>
<main>
      <nav class="navbar navbar-expand-lg bg-30 sticky-top py-3 ">
        <div class="container-fluid justify-content-center position-relative">
            <a class="navbar-brand text-white text-60" href="#">Add new Booking </a>
        </div>
    </nav>
    <div class="container py-4 ">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div>
                    <div class="card-body">
                        <form action="#" method="post">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mobile</label>
                                    <input type="tel" name="mobile" class="form-control" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Booking Date</label>
                                    <input type="date" name="booking_date" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Pickup Location</label>
                                <input type="text" name="pickuploc" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Drop Location</label>
                                <input type="text" name="droploc" class="form-control" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Car Number</label>
                                    <input type="text" name="carnum" class="form-control" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Car Model</label>
                                    <input type="text" name="carmodel" class="form-control" required>
                                </div>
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
                            <button type="submit " class="btn15 w-100 my-3 btn-primary">
                                Book Now
                            </button>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<?php include "footer.php"; ?>