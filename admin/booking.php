<?php
include "conn.php";
include 'header.php';
?>
<?php
function loadData()
{
    include "conn.php";

    try {
        $query = "SELECT id, name, email, mobile, pickuploc, droploc, carnum, carmodel, booking FROM form";
        $rslt =  $conn->query($query);
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    return $rslt;
}
$result = loadData();
?>
<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = $_POST['deleteid'];
    try {
        $sql = "DELETE FROM form WHERE id=$id";
        $conn->exec($sql);
        $result = loadData();
    } catch (PDOException $e) {
        echo "Error deleting record: " . $sql . "<br>" . $e->getMessage();
    }
}
?>
<?php
$query = "SELECT COUNT(*) as tottal_bookings FROM form";
$stmt = $conn->query($query);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$total_bookings = $row['tottal_bookings'];
?>
<main>
    <div>
        <div class="card-header bg-primary  align-items-center py-3">
            <h5 class="mb-0 fw-bold text-white text-center">
                </i> Car Booking Management
            </h5>
        </div>

        <div class="topbar">
              <div >
                  <a href="dashboard.php" class="fs-1 text-primary"><i class="bi bi-arrow-left-circle-fill"></i></a>
            <a href="employee.php" class="fs-1 text-primary"><i class="bi bi-arrow-right-circle-fill"></i></a>
        </div>
        </div>
        <div>
            <div class="d-flex justify-content-between align-items-center p-3 bg-white  rounded ">

                <div class=" shadow p-3 rounded-2">
                    <h6 class="text-muted mb-1">Total Bookings</h6>
                    <h2 class="fw-bold text-primary mb-0">
                        <?php echo $total_bookings; ?>
                    </h2>
                </div>

                <a href="manul-form-book.php" class="btn btn-primary shadow">
                    <i class="bi bi-plus-circle me-1"></i>
                    Add Manual Booking
                </a>

            </div>
            <div class="container-fluid table-responsive">
                <table id="example" class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-dark">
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
                        while ($row = $result->fetch()) { ?>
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
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">
                                            Edit
                                        </button>

                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#staticBackdrop<?php echo $row['id']; ?>">
                                            Delete
                                        </button>
                                    </div>

                                    <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editModalLabel<?php echo $row['id']; ?>">Edit Booking (ID: <?php echo $row['id']; ?>)< /h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-start">
                                                    <form class="row g-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Name</label>
                                                            <input type="text" class="form-control" value="<?php echo $row['name']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Email</label>
                                                            <input type="email" class="form-control" value="<?php echo $row['email']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Mobile</label>
                                                            <input type="text" class="form-control" value="<?php echo $row['mobile']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Pickup location</label>
                                                            <input type="text" class="form-control" value="<?php echo $row['pickuploc']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Drop location</label>
                                                            <input type="text" class="form-control" value="<?php echo $row['droploc']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Car Number</label>
                                                            <input type="text" class="form-control" value="<?php echo $row['carnum']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Car Model</label>
                                                            <input type="text" class="form-control" value="<?php echo $row['carmodel']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Booking Status</label>
                                                            <input type="text" class="form-control" value="<?php echo $row['booking']; ?>">
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-primary">Save changes</button>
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