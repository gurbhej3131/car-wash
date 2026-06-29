<?php
include "conn.php";
include "header.php";

// 1. DATE FILTER (Agar user kisi specific date ka dekhna chahe, default aaj ki date hogi)
$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// 2. SQL QUERY (Employe aur Attendance table ko JOIN kiya hai)
$sql = "SELECT attendance.id, employe.name, employe.role, attendance.value AS status, attendance.date 
        FROM attendance 
        INNER JOIN employe ON employe.id = attendance.emp_id 
        WHERE attendance.date = '$selected_date'";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>
<main>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Attendance Records</h2>
        <a href="index.php" class="btn btn-secondary">Take Attendance</a>
    </div>

    <div class="card p-3 mb-4 shadow-sm bg-light">
        <form method="GET" action="" class="row g-3 align-items-center">
            <div class="col-auto">
                <label for="date" class="col-form-label fw-bold">Select Date:</label>
            </div>
            <div class="col-auto">
                <input type="date" id="date" name="date" class="form-control" value="<?= $selected_date; ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th width="10%">SN</th>
                    <th>Employee Name</th>
                    <th>Role</th>
                    <th width="20%">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    $s = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        // Status ke hisab se Bootstrap Badges (Present ke liye Green, Absent ke liye Red)
                        $badge_color = ($row['status'] == 'present') ? 'bg-success' : 'bg-danger';
                ?>
                        <tr>
                            <td><?= $s++; ?></td>
                            <td><?= $row['name']; ?></td>
                            <td><?= $row['role']; ?></td>
                            <td>
                                <span class="badge <?= $badge_color; ?> text-capitalize px-3 py-2">
                                    <?= $row['status']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            No attendance records found for <b><?= $selected_date; ?></b>.
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>

<?php include "footer.php"; ?>