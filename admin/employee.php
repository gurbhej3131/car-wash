<?php
include "conn.php";

$sql = "SELECT id,name,mobile,email,address,role,date ,salary FROM employe";
$result = mysqli_query($conn, $sql);
if ($result) {
    // header("Location: existing-customer.php");
} else {
    die(mysqli_error($conn));
}




if (isset($_POST['deleteid'])) {

    $id = $_POST['deleteid'];

    $sql = "DELETE FROM employe WHERE id = '$id'";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: employee.php");
        exit();
    } else {
        die(mysqli_error($conn));
    }
}
include "header.php";
?>
<?php

$sql = "select count(*) as total from employe";
$resultcount = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($resultcount);
$data['total'];
?>

<main>
    <nav class="navbar navbar-expand-lg bg-30 sticky-top py-3 ">
        <div class="container-fluid justify-content-center position-relative">
            <a class="navbar-brand text-white text-60" href="#">Employement managment </a>
        </div>
    </nav>
    <div class="topbar">
    </div>
    <div class="d-flex justify-content-between align-items-center p-3 bg-white  rounded ">

        <div class=" shadow p-3 rounded-2">
            <h6 class="text-muted mb-1">Total Employee:<?php echo $data['total'] ?></h6>
            <h2 class="fw-bold text-primary mb-0">

            </h2>
        </div>

        <a href="employee-form.php" class="btn btn-secondary">+ Add Employee</a>

    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="">
                <table class="table table-hover table-striped " id="emp">
                    <thead class="">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Role</th>
                            <th>Date</th>
                            <th>Salary</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $s = 1;
                        while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?php echo $s++; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['mobile']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['address']; ?></td>
                                <td><?php echo $row['role']; ?></td>
                                <td><?php echo $row['date']; ?></td>
                                <td><?php echo $row['salary']; ?></td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="deleteid" value="<?php echo $row["id"]; ?>">
                                        <button type="submit" class="btn btn15"> Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</div>


<?php include "footer.php" ?>