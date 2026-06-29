<?php
include "conn.php";

$sql = "SELECT id,name,email,mobile,address,brand,model,color FROM customer";
$result = mysqli_query($conn, $sql);
if ($result) {
    // header("Location: existing-customer.php");
} else {
    die(mysqli_error($conn));
}
?>
<?php

if (isset($_POST['update'])) {

    $id      = $_POST['updateid'];
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $mobile  = $_POST['mobile'];
    $address = $_POST['address'];
    $brand   = $_POST['brand'];
    $model   = $_POST['model'];
    $color   = $_POST['color'];

    $sql = "UPDATE customer 
            SET 
                name='$name',
                email='$email',
                mobile='$mobile',
                address='$address',
                brand='$brand',
                model='$model',
                color='$color'
            WHERE id='$id'";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        // echo "";
        header('location:existing-customer.php');
    } else {
        die(mysqli_error($conn));
    }
}

?>

<?php

if (isset($_POST['deleteid'])) {

    $id = $_POST['deleteid'];

    $sql = "DELETE FROM customer WHERE id = '$id'";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: existing-customer.php");
        exit();
    } else {
        die(mysqli_error($conn));
    }
}
include "header.php";
?>
<main>
    <nav class="navbar navbar-expand-lg bg-30 sticky-top py-3 shadow-sm">
        <div class="container-fluid justify-content-center position-relative">
            <a class="navbar-brand text-white text-60" href="#">Customer management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>
    <div>
    
        <div>
            <div class="d-flex justify-content-between align-items-center p-3  rounded ">

                <div class="  p-3 rounded-2">
                    <h6 class="text-muted mb-1">Total Customer</h6>
                    <h2 class=" text-primary mb-0">
                    </h2>
                </div>

                <a href="new-custmor-form-from-existing.php" class="btn  bg-secondary-subtle ">
                    <i class="bi bi-plus-circle me-1"></i>
                    Add New Custmor
                </a>

            </div>
            <div class="container-fluid table-responsive">

                <table id="example" class="table table-hover table-striped align-middle">
                    <thead class="">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Address</th>
                            <th>Car Brand</th>
                            <th>Model</th>
                            <th>Color</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $s = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td class="fw-bold text-secondary"><?php echo $s++; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><span class="text-muted"><?php echo $row['email']; ?></span></td>
                                <td><?php echo $row['mobile']; ?></td>
                                <td><span class=""><?php echo $row['address']; ?></span></td>
                                <td><?php echo $row['brand']; ?></td>
                                <td><?php echo $row['model']; ?></td>
                                <td><?php echo $row['color']; ?></td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">
                                            Update
                                        </button>

                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#staticBackdrop<?php echo $row['id']; ?>">
                                            Delete
                                        </button> 
                                    </div>

                                    <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-lg"> 
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editModalLabel<?php echo $row['id']; ?>">
                                                        Edit Customer (ID: <?php echo $s++; ?>)
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-start">
                                                    <form method="POST" class="row g-3 ">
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
                                                            <label class="form-label fw-semibold">Address</label>
                                                            <input type="text" name="address" class="form-control" value="<?php echo $row['address']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Brand</label>
                                                            <input type="text" name="brand" class="form-control" value="<?php echo $row['brand']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Model</label>
                                                            <input type="text" name="model" class="form-control" value="<?php echo $row['model']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label fw-semibold">Color</label>
                                                            <input type="text" name="color" class="form-control" value="<?php echo $row['color']; ?>">
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            <button type="sumbit" name="update" class="btn btn-primary">Update</button>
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