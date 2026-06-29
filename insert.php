<?php
include "conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $carnum = $_POST['carnum'];
    $carmodel = $_POST['carmodel'];
    $booking = $_POST['booking'];
    $pickuploc = $_POST['pickuploc'];
    $droploc = $_POST['droploc'];

    $sql = "INSERT INTO form 
            (name, email, mobile, carnum, carmodel, booking, pickuploc, droploc)
            VALUES 
            (:name, :email, :mobile, :carnum, :carmodel, :booking, :pickuploc, :droploc)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':mobile' => $mobile,
        ':carnum' => $carnum,
        ':carmodel' => $carmodel,
        ':booking' => $booking,
        ':pickuploc' => $pickuploc,
        ':droploc' => $droploc
    ]);
    header ("location: form.php");
}
?>