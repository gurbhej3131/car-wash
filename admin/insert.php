
<?php
include "conn.php";

if(isset($_POST['save']))
{
    $name    = $_POST['name'];
    $mobile  = $_POST['mobile'];
    $email   = $_POST['email'];
    $address = $_POST['address'];   
    $role    = $_POST['role'];
    $date = date('Y-m-d', strtotime($_POST['date']));
    $salary  = $_POST['salary'];

    $sql = "INSERT INTO employe
    (name,mobile,email,address,role,date,salary)
    VALUES('$name','$mobile','$email','$address','$role','$date','$salary')";
    $conn->exec($sql);
    header("Location: employee.php");
    exit();
}

?>
