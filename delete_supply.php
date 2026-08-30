<?php

include("db.php");

if (!isset($_GET['id'])) {
    echo "Invalid supply ID.";
    exit;
}

$id = $_GET['id'];

$sql = "DELETE FROM supplies WHERE id = $id";

if (mysqli_query($conn, $sql)) {

    header("Location: volunteer.php");
    exit;

} else {

    echo "Error deleting supply: " . mysqli_error($conn);
}

?>