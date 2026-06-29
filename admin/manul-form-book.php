

<?php
include "conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $carnum = $_POST['carnum'];
    $carmodel = $_POST['carmodel'];
    $booking = $_POST['booking'];
    $pickuploc = $_POST['pickuploc'];
    $droploc = $_POST['droploc'];

    $sql = "INSERT INTO form 
            (name, email, mobile, carnum, carmodel, booking, pickuploc, droploc)
            VALUES 
            (:name, :email, :mobile, :carnum, :carmodel, :booking, :pickuploc, :droploc)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':mobile' => $mobile,
        ':carnum' => $carnum,
        ':carmodel' => $carmodel,
        ':booking' => $booking,
        ':pickuploc' => $pickuploc,
        ':droploc' => $droploc
    ]);
    header("location: booking.php");
}

include "header.php";
?>

<main class="py-4">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            
            <a href="booking.php" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>

        <div class="card shadow-lg border-0 rounded-4 mx-auto"    >

            <div class="card-header bg-primary text-white text-center py-3">
                <h3 class="mb-0">
                    <i class="bi bi-car-front-fill me-2"></i>
                    Manual Booking
                </h3>
            </div>

            <div class="card-body p-4">
                <form  method="POST">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mobile Number</label>
                            <input type="tel" name="mobile" class="form-control" placeholder="Mobile Number" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Car Number</label>
                            <input type="text" name="carnum" class="form-control" placeholder="Car Number" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Car Model</label>
                            <input type="text" name="carmodel" class="form-control" placeholder="Car Model" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Service</label>
                            <select name="booking" class="form-select" required>
                                <option value="">Select Service</option>
                                <option>Basic Wash</option>
                                <option>Premium Wash</option>
                                <option>Interior Cleaning</option>
                                <option>Full Detailing</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pickup Location</label>
                            <input type="text" name="pickuploc" class="form-control" placeholder="Pickup Location" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Drop Location</label>
                            <input type="text" name="droploc" class="form-control" placeholder="Drop Location" required>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                                <i class="bi bi-check-circle me-2"></i>
                                Book Now
                            </button>
                        </div>

                    </div>

                </form>
            </div>

        </div>

    </div>

</main>

<?php
include "footer.php";
?>