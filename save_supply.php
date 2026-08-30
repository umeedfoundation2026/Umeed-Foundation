<?php

include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item_name = $_POST["item_name"];
    $category = $_POST["category"];
    $available = $_POST["available"];
    $required = $_POST["required"];
    $supplier = $_POST["supplier"];
    $source = $_POST["source"];
    $date_received = $_POST["date_received"];
    $status = $_POST["status"];
    $description = $_POST["description"];


    $sql = "INSERT INTO supplies
            (item_name, category, available, required, supplier, source, date_received, status, description)
            VALUES
            ('$item_name', '$category', '$available', '$required', '$supplier', '$source', '$date_received', '$status', '$description')";


    if (mysqli_query($conn, $sql)) {

        echo "<h2>Supply Added Successfully!</h2>";
        echo "<p>The supply information has been saved.</p>";

        echo '<a href="volunteer.php">Back to Volunteer Page</a>';

    } else {

        echo "Error: " . mysqli_error($conn);

    }

}

?>