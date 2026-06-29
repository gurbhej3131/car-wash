<?php
session_start();
if ($_SESSION["check_login"] !== true) {
    header("location: dashboard.php");
}
include "header.php";
include "conn.php";

$employeeQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM employe");
$employeeData = mysqli_fetch_assoc($employeeQuery);
$totalEmployees = $employeeData['total'];

$customerQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM customer");
$customerData = mysqli_fetch_assoc($customerQuery);
$totalCustomers = $customerData['total'];


$bookingQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM form");
$bookingData = mysqli_fetch_assoc($bookingQuery);
$totalBookings = $bookingData['total'];

$today = date('Y-m-d');

$presentQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) as total
     FROM attendance
     WHERE value='present'
     AND date='$today'"
);

$presentData = mysqli_fetch_assoc($presentQuery);
$presentToday = $presentData['total'];

$absentToday = $totalEmployees - $presentToday;

$attendancePercent = 0;
if ($totalEmployees > 0) {
    $attendancePercent = round(($presentToday / $totalEmployees) * 100);
}

$recentBookings = mysqli_query(
    $conn,
    "SELECT *
     FROM form
     ORDER BY id DESC
     LIMIT 5"
);

$employeeStatus = mysqli_query(
    $conn,
    "SELECT
        e.id,
        e.name,
        e.role,
        a.value
     FROM employe e
     LEFT JOIN attendance a
     ON e.id = a.emp_id
     AND a.date = '$today'
     ORDER BY e.name ASC"
);
?>

<main>

    <nav class="navbar navbar-expand-lg bg-30 sticky-top py-3 shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand text-white text-60" href="#">
                Dashboard
            </a>
            <a class="btn btn-outline-light" href="logout.php">Sign out</a>
        </div>
    </nav>

    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h4>
                    Welcome Admin
                </h4>
                <p class="text-muted">
                    Today's Overview
                </p>
            </div>
        </div>


        <div class="row g-3">

            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6>Total Bookings</h6>
                        <h2><?= $totalBookings ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6>Total Customers</h6>
                        <h2><?= $totalCustomers ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6>Total Employees</h6>
                        <h2><?= $totalEmployees ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6>Attendance %</h6>
                        <h2><?= $attendancePercent ?>%</h2>
                    </div>
                </div>
            </div>

        </div>



        <div class="row g-3 mt-2">
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6>Present Today</h6>
                        <h2 class="text-success">
                            <?= $presentToday ?>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6>Absent Today</h6>
                        <h2 class="text-danger">
                            <?= $absentToday ?>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6>Date</h6>
                        <h2>
                            <?= date('d M Y') ?>
                        </h2>
                    </div>
                </div>
            </div>

        </div>

        <div class="row mt-4">
            <div class="col-lg-6 mb-3">
                <div class="card shadow-sm">
                    <div class="card-header">
                        Attendance Chart
                    </div>
                    <div class="card-body">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-3">
                <h1></h1>
            </div>

        </div>


        <div class="row mt-3">

            <div class="col-lg-6 mb-3">

                <div class="card shadow-sm">
                    <div class="card-header">
                        Recent Bookings
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered">

                            <thead>
                                <tr>
                                    <th>ID</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php while ($booking = mysqli_fetch_assoc($recentBookings)) { ?>

                                    <tr>
                                        <td><?= $booking['id']; ?></td>
                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>



            <div class="col-lg-6 mb-3">

                <div class="card shadow-sm">
                    <div class="card-header">
                        Employee Attendance Status
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered">

                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php while ($emp = mysqli_fetch_assoc($employeeStatus)) { ?>

                                    <tr>

                                        <td>
                                            <?= htmlspecialchars($emp['name']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($emp['role']) ?>
                                        </td>

                                        <td>

                                            <?php
                                            if ($emp['value'] == 'present') {
                                                echo '<span class="badge bg-success">Present</span>';
                                            } else {
                                                echo '<span class="badge bg-danger">Absent</span>';
                                            }
                                            ?>

                                        </td>

                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



<?php include "footer.php"; ?>