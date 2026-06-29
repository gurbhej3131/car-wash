<?php
include "conn.php";

if (isset($_GET['deleteid'])) {

    $id = $_GET['deleteid'];
    deleteData($conn, $id);
}

function deleteData($conn, $id)
{
    $query = "DELETE FROM form WHERE id = $id";
    if (($conn->query($query)) === TRUE) {
        echo "success";
    } else {
        echo "error in deletion";
    }
}
