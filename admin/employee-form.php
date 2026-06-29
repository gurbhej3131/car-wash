<?php
include "conn.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name    = $_POST['name'];
    $mobile  = $_POST['mobile'];
    $email   = $_POST['email'];
    $role = $_POST['role'];
    $date   = $_POST['date'];
    $salary   = $_POST['salary'];
    $address   = $_POST['address'];
    
    $sql = "INSERT INTO employe (name,mobile,email,role,date,salary,address)
    VALUES ('$name','$mobile','$email','$role','$date','$salary','$address')";
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        // echo "Data instert success";
        header('location:employee.php');
        } else {
            die(mysqli_error($conn));
            }
            }
            include "header.php";

?>
<main>
      <nav class="navbar navbar-expand-lg bg-30 sticky-top py-3 ">
        <div class="container-fluid justify-content-center position-relative">
            <a class="navbar-brand text-white text-60" href="#">Add new Employee </a>
        </div>
    </nav>
    <div class="p-3">
        <a href="employee.php" class="btn btn-primary">BACK</a>
    </div>
    <div class="container d-flex justify-content-center align-items-center   mt-4 ">
        <div class="card shadow w-75">
            <div class="card-header">
                <h4>Add Employee</h4>
            </div>

            <div class="card-body">
                <form action="#" method="POST">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Employee Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Name" required>
                        </div>


                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="tel" name="mobile" class="form-control" placeholder="Enter Mobile Number" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter Email">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select">
                                <option value="">Select Role</option>
                                <option value="Manager">Manager</option>
                                <option value="Supervisor">Supervisor</option>
                                <option value="Washer">Washer</option>
                                <option value="Cleaner">Cleaner</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Joining Date</label>
                            <input type="date" name="date" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Salary</label>
                            <input type="number" name="salary" class="form-control" placeholder="Enter Salary">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" rows="3" class="form-control" placeholder="Enter Address"></textarea>
                        </div>

                        <div class="col-md-12">
                            <button type="submit" name="save" class="btn btn-primary">
                                Save Employee
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                Reset
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</main>

<?php
include "footer.php";
?>