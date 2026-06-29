
<?php
$currentPage = basename($_SERVER['PHP_SELF']);

include "conn.php"; 

// 2. Default backup image agar database me kuch na ho
$global_profile_pic = "img/profile_1782461592.png"; 

// 3. Database se picture ka path fetch karna (Yahan $conn aapki conn.php file se aa rha hai)
$fetch_img_sql = "SELECT img_source FROM profile_img LIMIT 1";
$img_result = $conn->query($fetch_img_sql);

if ($img_result && $img_result->num_rows > 0) {
    $row = $img_result->fetch_assoc();
    if (!empty($row['img_source']) && file_exists($row['img_source'])) {
        $global_profile_pic = $row['img_source'];
    }
}

?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin | Car Wash</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.datatables.net/2.3.8/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>


<body>
    <div class="d-flex">
        <aside>
            <div class="d-flex  flex-column flex-shrink-0 p-3 text-dark  w-100 vh-100"> <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">      
                <!-- <svg class="bi pe-none me-2" width="40" height="32" aria-hidden="true">
                        <use xlink:href="#bootstrap"></use>
                    </svg> -->
                    <img src="<?php echo $global_profile_pic; ?>" class="w-25 rounded-circle border-1 border border-white me-3 ms-1" alt="">
                            
                         <span class="fs-4 color-text fw-bold">Shine CarWash</span> </a>
                <hr>
                <ul class="nav p-3 rounded-4 gap-4 nav-pills shadow flex-column mb-auto">
                    <li class="mb-2 list-unstyled">
                        <a href="dashboard.php"
                            class="btn w-100 btn-toggle text-white  d-flex align-items-center justify-content-between p rounded-3 shadow-sm border-0 <?= ($currentPage == 'dashboard.php') ? ' active' : ''; ?>">
                            <span class="text-dark ">
                                <i class="bi bi-speedometer2 me-2"></i>
                                Dashboard
                            </span>
                        </a>
                    </li>


                    <li class="mb-2 fs list-unstyled">
                        <button class="btn w-100  btn-toggl e  text-white d-flex align-items-center justify-content-between  rounded-3 shadow-sm border-0"
                            data-bs-toggle="collapse"
                            data-bs-target="#home-collapse"
                            aria-expanded="false">
                            <span class="d-flex text-dark   align-items-center">
                                <i class="bi bi-people-fill me-2"></i> Customers
                            </span>
                            <i class="text-dark bi bi-chevron-down toggle-icon transition-transform"></i>
                        </button>

                        <div class="collapse w-100 bg-secondary-subtle border rounded-3 mt-1" id="home-collapse">
                            <ul class="btn-toggle-nav list-unstyled fw-normal p-2 my-1 small">
                                <li class="mb-1">
                                    <a href="new-custmor-form.php" class="nav-link px-3 py-2 fs-6 text-dark d-flex align-items-center rounded-2 hover-bg-effect">
                                        <i class="bi bi-person-plus-fill me-3 text-secondary"></i>Add new customer
                                    </a>
                                </li>
                                <li>
                                    <a href="existing-customer.php" class="nav-link px-3 py-2 fs-6 text-dark d-flex align-items-center rounded-2 hover-bg-effect">
                                        <i class="bi bi-person-lines-fill me-3 text-secondary"></i>Existing customer
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="mb-2 list-unstyled">
                        <button class="btn w-100  btn-toggle  text-white d-flex align-items-center justify-content-between rounded-3 shadow-sm border-0"
                            data-bs-toggle="collapse"
                            data-bs-target="#booking-collapse"
                            aria-expanded="false">
                            <span class="d-flex text-dark  align-items-center">
                                <i class="bi bi-bookmark-fill me-2"></i> Bookings
                            </span>
                            <i class="bi text-dark bi-chevron-down toggle-icon transition-transform"></i>
                        </button>

                        <div class="collapse w-100 bg-secondary-subtle border rounded-3 mt-1" id="booking-collapse">
                            <ul class="btn-toggle-nav list-unstyled fw-normal p-2 my-1 small">
                                <li class="mb-1">
                                    <a href="newbooking.php" class="  nav-link px-3 py-2 fs-6 text-dark d-flex align-items-center rounded-2 hover-bg-effect">
                                        New Booking
                                    </a>
                                </li>

                                <li class="mb-1">
                                    <a href="showbooking.php" class="nav-link px-3 py-2 fs-6 text-dark d-flex align-items-center rounded-2 hover-bg-effect">
                                        Show all Booking
                                    </a>
                                </li>
                                <li class="mb-1">
                                    <a href="cancle.php" class="nav-link px-3 py-2  text-dark d-flex align-items-center rounded-2 hover-bg-effect">
                                        Cancled Booking
                                    </a>
                                </li>
                                <li class="mb-1">
                                    <a href="#" class="nav-link px-3 py-2  text-dark d-flex align-items-center rounded-2 hover-bg-effect">
                                        Deleted Booking
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>



                    <li class="mb-2 list-unstyled">
                        <button class="btn w-100  btn-toggl e  text-white d-flex align-items-center justify-content-between  rounded-3 shadow-sm border-0"
                            data-bs-toggle="collapse"
                            data-bs-target="#employee-collapse"
                            aria-expanded="false">
                            <span class="d-flex align-items-center  text-dark">
                                <i class="bi bi-people-fill me-2"></i> Employees
                            </span>
                            <i class="bi text-dark bi-chevron-down toggle-icon transition-transform"></i>
                        </button>

                        <div class="collapse w-100 bg-secondary-subtle border rounded-3 mt-1" id="employee-collapse">
                            <ul class="btn-toggle-nav list-unstyled fw-normal p-2 my-1 small">
                                <li class="mb-1">
                                    <a href="employee-form.php" class="nav-link px-3 py-2 fs-6 text-dark d-flex align-items-center rounded-2 hover-bg-effect">
                                        <i class="bi bi-person-plus-fill me-3 text-secondary"></i>Add new Employe
                                    </a>
                                </li>
                                <li>
                                    <a href="employee.php" class=" nav-link px-3 py-2 fs-6 text-dark d-flex align-items-center rounded-2 hover-bg-effect">
                                        <i class="bi bi-person-lines-fill me-3 text-secondary"></i>Existing Employe
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="mb-2 list-unstyled">
                        <a href="attendance-management.php"
                            class="btn w-100 btn-toggle text-white  d-flex align-items-center justify-content-between p rounded-3 shadow-sm border-0 <?= ($currentPage == 'dashboard.php') ? ' active' : ''; ?>">
                            <span class="text-dark ">
                                <i class="bi bi-calendar2-check-fill me-1"></i>
                                Attendance management
                            </span>
                        </a>
                    </li>
                    <li class="mb-2 list-unstyled">
                        <a href="view-attendance.php"
                            class="btn w-100 btn-toggle text-white  d-flex align-items-center justify-content-between p rounded-3 shadow-sm border-0 <?= ($currentPage == 'dashboard.php') ? ' active' : ''; ?>">
                            <span class="text-dark ">
                                <i class="bi bi-calendar2-check-fill me-1"></i>
                                View Attendance
                            </span>
                        </a>
                    </li>

                    <li class="mb-2 list-unstyled">
                        <button class="btn w-100  btn-toggle  text-white d-flex align-items-center justify-content-between  rounded-3 shadow-sm border-0"
                            data-bs-toggle="collapse"
                            data-bs-target="#salary-collapse"
                            aria-expanded="false">
                            <span class="d-flex align-items-center  text-dark">
                                <i class="bi bi-wallet-fill me-2"></i> Salary Management
                            </span>
                            <i class="bi bi-chevron-down text-dark toggle-icon transition-transform"></i>
                        </button>

                        <div class="collapse w-100 bg-secondary-subtle border  rounded-3 mt-1" id="salary-collapse">
                            <ul class="btn-toggle-nav list-unstyled fw-normal p-2 my-1 small">
                                <li class="mb-1">
                                    <a href="salary.php" class="nav-link px-3 py-2 fs-6 text-dark d-flex align-items-center rounded-2 hover-bg-effect">
                                        <i class="bi bi-person-plus-fill me-3 text-dark"></i> Employees salary
                                    </a>
                                </li>
                                <li>
                                    <a href="salary-record.php" class="nav-link px-3 py-2 fs-6 text-dark d-flex align-items-center rounded-2 hover-bg-effect">
                                        <i class="bi bi-person-lines-fill me-3 text-dark"></i>Salary Record
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                </ul>
                <hr>
                <div class="dropdown"> <a href="#" class="d-flex align-items-center text-secondary text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"> <img src="<?php echo $global_profile_pic; ?>" alt="" width="32" height="32" class="rounded-circle me-2"> <strong>mdo</strong> </a>
                    <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                        <li><a class="dropdown-item" href="#">New project...</a></li>
                        <li><a class="dropdown-item" href="settings.php">Settings</a></li>
                        <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        
                        <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
                    </ul>
                </div>
            </div>
        </aside>