<?php
include "conn.php";
include "header.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $att = $_POST['attendance'];
    $employee_ids = $_POST['employee_id'];
    $date = $_POST['attendance_date'];

    foreach ($employee_ids as $emp_id) {
        $status = isset($att[$emp_id]) ? $att[$emp_id] : 'absent';
        mysqli_query($conn,

            "INSERT INTO attendance (`value`, emp_id, `date`)
             VALUES ('$status', '$emp_id', '$date')"
        );
    }

    echo "";
}

$sql = "SELECT id, name, role FROM employe";
$employee_result = mysqli_query($conn, $sql);
if (!$employee_result) {
    die(mysqli_error($conn));
}
?>

<main>
    <nav class="navbar navbar-expand-lg bg-30 sticky-top py-3 shadow-sm">
        <div class="container-fluid justify-content-center position-relative">
            <a class="navbar-brand text-white text-60" href="#">Attendance management</a>
        </div>
    </nav>

    <form class="container" action="" method="POST">
        
        <input type="date" name="attendance_date" class="form-control w-25 my-2" value="<?php echo date('Y-m-d'); ?>">

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Attendance</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $s = 1;
                while ($row = mysqli_fetch_assoc($employee_result)) {
                ?>
                    <tr>
                        <td><?= $s++; ?></td>
                        <td><?= $row['name']; ?></td>
                        <td><?= $row['role']; ?></td>
                        <td>
                            <input type="hidden" name="employee_id[]" value="<?= $row['id']; ?>">

                            <div class="btn-group" role="group">
                                <label class="me-3">
                                    <input type="radio" name="attendance[<?= $row['id']; ?>]" value="present"> Present
                                </label>
                                <label>
                                    <input type="radio" name="attendance[<?= $row['id']; ?>]" value="absent" > Absent
                                </label>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        
        <button type="submit" class="btn btn-primary">Save Attendance</button>
        <a class="btn btn-primary" href="view-attendance.php">View Attendance</a>
    </form>
</main>

<?php include "footer.php"; ?>