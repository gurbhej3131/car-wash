<?php
include "header.php";
include "conn.php";
?>

<?php

$sql = "select count(*) as total from employe";
$resultcount = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($resultcount);
$data['total'];

$sql = "select count(*) as total from customer";
$resultcount = mysqli_query($conn, $sql);
$datac = mysqli_fetch_assoc($resultcount);
$datac['total'];

$sql = "select count(*) as total from form";
$resultcount = mysqli_query($conn, $sql);
$datab = mysqli_fetch_assoc($resultcount);
$datab['total'];


?>

<main>

    <nav class="navbar navbar-expand-lg bg-30 sticky-top py-3 shadow-sm">
        <div class="container-fluid ">
            <a class="navbar-brand text-white text-60" href="#">Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
        </nav>

        <div class="topbar"></div>
        <div class="container mt-3">
            <div class="row g-3">

                <div class="col-lg-8">
                    <div class="row g-3">

                        <div class="col-12 col-sm-6 col-xl-4">
                            <div class="card border-2 shadow-sm h-100">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="text-muted mb-1">Total Bookings</h6>
                                        <h3 class="mb-0 py-2 fw-bold">
                                            <?php echo $datab['total'] ?>
                                        </h3>
                                    </div>
                                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded">
                                        <i class="bi bi-car-front fs-3"></i>
                                    </div>
                                </div>
                                <a href="booking.php" class="btn btn-primary m-2 fw-bold">
                                    Check Activity
                                </a>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-xl-4">
                            <div class="card border-2 shadow-sm h-100">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="text-muted mb-1">Total Customer</h6>
                                        <h3 class="mb-0 py-2 fw-bold">
                                            <?php echo $datac['total'] ?>
                                        </h3>
                                    </div>
                                    <div class="bg-success bg-opacity-10 text-success p-3 rounded">
                                        <i class="bi bi-people fs-3"></i>
                                    </div>
                                </div>
                                <a href="employee.php" class="btn btn-primary m-2 fw-bold">
                                    Check Activity
                                </a>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-xl-4">
                            <div class="card border-2 shadow-sm h-100">
                                <div class="card-body d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="text-muted mb-1">Today Employee Present</h6>
                                        <h3 class="mb-0 py-2 fw-bold">
                                            <?php echo $data['total'] ?>
                                        </h3>
                                    </div>
                                </div>
                                <a href="attendance-management.php" class="btn btn-primary m-2 fw-bold">
                                    Check Attendance
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container mt-4">
            <div class="row g-3">

                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <canvas id="myChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

</main>

<?php
include "footer.php";
?>