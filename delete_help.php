<?php

include("db.php");

if (!isset($_GET["id"])) {
    echo "Invalid request.";
    exit;
}

$id = (int) $_GET["id"];

$sql = "DELETE FROM help_requests WHERE id = $id";

if (mysqli_query($conn, $sql)) {

    header("Location: help_requests.php");
    exit;

} else {

    echo "Delete failed: " . mysqli_error($conn);
}

?>