<?php

include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST["full_name"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $category = $_POST["category"];
    $children = $_POST["children"];
    $message = $_POST["message"];

    $sql = "INSERT INTO help_requests
            (full_name, phone, email, category, children, message)
            VALUES
            ('$full_name', '$phone', '$email', '$category', '$children', '$message')";

    if (mysqli_query($conn, $sql)) {

        header("Location:help_requests.php");
        exit();

    } else {

        echo "Error: " . mysqli_error($conn);

    }
}

?>