<?php
try {
    $query = "SELECT id, name, email, mobile, pickuploc, droploc, carnum, carmodel, booking FROM form";
    $result = $conn->query($query);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>