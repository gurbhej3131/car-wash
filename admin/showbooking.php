<?php
include "conn.php";

if (isset($_POST['cancleid'])) {

    $id = $_POST['cancleid'];

    mysqli_query($conn,
    "INSERT INTO cancel_booking
     SELECT * FROM form
     WHERE id='$id'");

    mysqli_query($conn,
    "DELETE FROM form
     WHERE id='$id'");

    header("Location: showbooking.php");
    exit();
}

$sql = "SELECT id,name,email,mobile,carnum,carmodel,booking,pickuploc,droploc FROM form";
$result = mysqli_query($conn, $sql);
if ($result) {
    // header("Location: existing-customer.php");
} else {
    die(mysqli_error($conn));
}

if (isset($_POST['deleteid'])) {

    $id = (int)$_POST['deleteid'];

    $sql = "DELETE FROM form WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: showbooking.php");
    } else {
        die(mysqli_error($conn));
    }
}

if (isset($_POST['update'])) {

    $id        = $_POST['updateid'];
    $name      = $_POST['name'];
    $email     = $_POST['email'];
    $mobile    = $_POST['mobile'];
    $carnum    = $_POST['carnum'];
    $carmodel  = $_POST['carmodel'];
    $booking   = $_POST['booking'];
    $pickuploc = $_POST['pickuploc'];
    $droploc   = $_POST['droploc'];

    $sql = "UPDATE form SET
            name='$name',
            email='$email',
            mobile='$mobile',
            carnum='$carnum',
            carmodel='$carmodel',
            booking='$booking',
            pickuploc='$pickuploc',
            droploc='$droploc'
            WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {

        header("Location: showbooking.php");
    } else {
        die(mysqli_error($conn));
    }
}
include "header.php";
?>
<main>
    <nav class="navbar navbar-expand-lg bg-30 sticky-top py-3 ">
        <div class="container-fluid justify-content-center position-relative">
            <a class="navbar-brand text-white text-60" href="#">All Booking </a>
        </div>
    </nav>
    <div>
        <div>
            <div class="container-fluid py-2 table-responsive">
                <table id="example" class="table table-hover table-striped ">
                    <thead class="">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Car Number</th>
                            <th>Car Model</th>
                            <th>Booking</th>
                            <th>Pickup</th>
                            <th>Drop</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $s = 1;
                        while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td class="fw-bold text-secondary"><?php echo $s++; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><span class="text-muted"><?php echo $row['email']; ?></span></td>
                                <td><?php echo $row['mobile']; ?></td>
                                <td><span class=""><?php echo $row['carnum']; ?></span></td>
                                <td><?php echo $row['carmodel']; ?></td>
                                <td><?php echo $row['booking']; ?></td>
                                <td><?php echo $row['pickuploc']; ?></td>
                                <td><?php echo $row['droploc']; ?></td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button type="button" class="btn btn-sm btn15 text-primary fw-bold" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">
                                            Edit
                                        </button>
                                        <button type="button" class="btn15 " data-bs-toggle="modal" data-bs-target="#cancle<?php echo $row['id']; ?>">
                                            Cancle
                                        </button>

                                        <button type="button" class=" text-danger fw-bold btn15" data-bs-toggle="modal" data-bs-target="#staticBackdrop<?php echo $row['id']; ?>">
                                            Delete
                                        </button>
                                    </div>

                                    <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-body text-start">
                                                    <form class="row g-3" method="POST">
                                                        <input type="hidden" name="updateid" value="<?php echo $row['id']; ?>">
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Name</label>
                                                            <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Email</label>
                                                            <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Mobile</label>
                                                            <input type="text" name="mobile" class="form-control" value="<?php echo $row['mobile']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Pickup location</label>
                                                            <input type="text" name="pickuploc" class="form-control" value="<?php echo $row['pickuploc']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Drop location</label>
                                                            <input type="text" name="droploc" class="form-control" value="<?php echo $row['droploc']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Car Number</label>
                                                            <input type="text" name="carnum" class="form-control" value="<?php echo $row['carnum']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Car Model</label>
                                                            <input type="text" name="carmodel" class="form-control" value="<?php echo $row['carmodel']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Booking Status</label>
                                                            <input type="text" name="booking" class="form-control" value="<?php echo $row['booking']; ?>">
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            <button type="sumbit" name="update" class="btn btn-primary">Save changes</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="staticBackdrop<?php echo $row['id']; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header border-0 pb-0">
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-center py-4">
                                                    <h4 class="text-danger mb-2">Are you sure?</h4>
                                                    <p class="text-muted mb-0">Do you really want to delete this booking record? This action cannot be undone.</p>
                                                </div>
                                                <div class="modal-footer border-0 pt-0 d-flex justify-content-center">
                                                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">No, Cancel</button>
                                                    <form class="deleteForm d-inline" method="POST">
                                                        <input type="hidden" name="deleteid" value="<?php echo $row["id"]; ?>">
                                                        <button type="submit" class="btn btn-danger px-4">Yes, Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="modal fade" id="cancle<?php echo $row['id']; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header border-0 pb-0">
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-center py-4">
                                                    <h4 class="text-danger mb-2">Are you sure?</h4>
                                                    <p class="text-muted mb-0">Do you really want to cancle this record? .</p>
                                                </div>
                                                <div class="modal-footer border-0 pt-0 d-flex justify-content-center">
                                                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">No, Cancel</button>
                                                    <form class="" method="POST">
                                                        <input type="hidden" name="cancleid" value="<?php echo $row["id"]; ?>">
                                                        <button type="submit" class="btn btn-danger px-4">Yes, Cancle</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="liveToast" class="toast text-bg-success border-0 shadow">
            <div class="toast-header bg-success text-white">
                <strong class="me-auto">Success</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                Record updated/deleted successfully.
            </div>
        </div>
    </div>
    </div>
</main>
<?php
include 'footer.php';
?>