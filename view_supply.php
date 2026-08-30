<?php

include("db.php");

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "SELECT * FROM supplies WHERE id = $id";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

    } else {

        echo "Supply record not found.";
        exit;
    }

} else {

    echo "Invalid request.";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Supply | Umeed Foundation</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="admin-page">

        <div class="admin-header">

            <span>UMEED FOUNDATION</span>

            <h1>Supply Details</h1>

            <p>View Supply Information</p>

        </div>


        <div class="admin-table-container">

            <p><strong>ID:</strong> <?php echo $row['id']; ?></p>

            <p><strong>Item Name:</strong> <?php echo $row['item_name']; ?></p>

            <p><strong>Category:</strong> <?php echo $row['category']; ?></p>

            <p><strong>Quantity Available:</strong> <?php echo $row['available']; ?></p>

            <p><strong>Quantity Required:</strong> <?php echo $row['required']; ?></p>

            <p><strong>Supplier:</strong> <?php echo $row['supplier']; ?></p>

            <p><strong>Supply Source:</strong> <?php echo $row['source']; ?></p>

            <p><strong>Date Received:</strong> <?php echo $row['date_received']; ?></p>

            <p><strong>Status:</strong> <?php echo $row['status']; ?></p>

            <p><strong>Description:</strong> <?php echo $row['description']; ?></p>

            <br>

            <a href="volunteer.php">Back to Supplies</a>

        </div>

    </div>

</body>

</html>