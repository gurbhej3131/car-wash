<?php
include "header.php";
include "conn.php";

$sql = "SELECT * FROM cancel_booking";
$result = mysqli_query($conn, $sql);

?>

<main>
    <nav class="navbar navbar-expand-lg bg-30 sticky-top py-3 shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand text-white text-60" href="#">
                Cancle Booking
            </a>
            <a class="btn btn-outline-light" href="logout.php">Sign out</a>
        </div>
    </nav>
    <div class="container mt-4">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Car Number</th>
                    <th>Car Model</th>
                    <th>Booking</th>
                    <th>Pickup</th>
                    <th>Drop</th>
                </tr>
            </thead>
            <tbody>

                <?php
                   $s=1; 
                while
                 ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo $s++ ; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['mobile']; ?></td>
                        <td><?php echo $row['carnum']; ?></td>
                        <td><?php echo $row['carmodel']; ?></td>
                        <td><?php echo $row['booking']; ?></td>
                        <td><?php echo $row['pickuploc']; ?></td>
                        <td><?php echo $row['droploc']; ?></td>
                    </tr>
                <?php
                }
                ?>

            </tbody>
        </table>
    </div>

</main>

<?php
include "footer.php";
?>