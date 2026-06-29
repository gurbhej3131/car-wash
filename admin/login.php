<?php
session_start();
if ($_SESSION["check_login"] == true) {
    header("location: dashboard.php");
}
include "conn.php";
?>
<?php

 if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
     $email = trim(htmlspecialchars($_POST['email']));
     $password = trim(htmlspecialchars($_POST['password']));
 
     $sql = "SELECT  email, password  FROM  users where email='$email' and password='$password'";
 
     $rslt = $conn->query($sql);
     if (mysqli_num_rows($rslt) > 0) {
         $row = $rslt->fetch_assoc();
         if ($row["password"] == $password) {
             $_SESSION["check_login"] = true;
             header("location: dashboard.php");
         } else {
             echo "Password incorrect!!";
         }
     } else {
         echo "Password or username invalid!!";
     }
 }

 ?> 
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Car Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-8 col-md-6 col-lg-4">

                <div class="card shadow border-0 rounded-4">
                    <div class="card-body p-4 p-sm-5">

                        <div class="text-center mb-4">
                            <div class="bg-primary text-white d-inline-flex align-items-center justify-content-center rounded-circle p-3 mb-2" style="width: 60px; height: 60px;">
                                <i class="bi bi-car-front-fill fs-3"></i>
                            </div>
                            <h4 class="fw-bold text-dark mt-2">Welcome Back</h4>
                            <p class="text-muted small">Login to manage your bookings</p>
                        </div>

                        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold text-secondary small">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" name="email" id="email" class="form-control border-start-0 ps-0" placeholder="name@example.com" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="password" class="form-label fw-semibold text-secondary small mb-0">Password</label>
                                    <a href="#" class="text-decoration-none small text-primary">Forgot?</a>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" name="password" id="password" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
                                </div>
                            </div>

                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="rememberMe">
                                <label class="form-check-label text-muted small" for="rememberMe">Remember me on this device</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-bold shadow-sm">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Sign In
                            </button>

                        </form>


                    </div>
                </div>
                

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>