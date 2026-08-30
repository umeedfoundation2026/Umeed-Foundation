<?php

include("db.php");

if (isset($_GET["id"])) {

    $id = $_GET["id"];

    $sql = "SELECT * FROM help_requests WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

    } else {

        echo "Help request not found.";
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

    <title>View Help Request | Umeed Foundation</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .view-page {
            min-height: 100vh;
            background: #f5fbff;
            padding: 60px 20px;
        }

        .view-container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(13, 49, 80, 0.12);
        }

        .view-container h1 {
            color: #0d3150;
            text-align: center;
            margin-bottom: 30px;
        }

        .info-row {
            padding: 15px 0;
            border-bottom: 1px solid #d9eaf2;
        }

        .info-row strong {
            color: #0d3150;
            display: inline-block;
            width: 150px;
        }

        .info-row span {
            color: #50677b;
        }

        .back-help-btn {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 25px;
            background: #2f80c0;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.3s;
        }

        .back-help-btn:hover {
            background: #174a73;
        }

    </style>

</head>

<body>

    <div class="view-page">

        <div class="view-container">

            <h1>Help Request Details</h1>

            <div class="info-row">
                <strong>ID:</strong>
                <span><?php echo $row["id"]; ?></span>
            </div>

            <div class="info-row">
                <strong>Full Name:</strong>
                <span><?php echo $row["full_name"]; ?></span>
            </div>

            <div class="info-row">
                <strong>Phone:</strong>
                <span><?php echo $row["phone"]; ?></span>
            </div>

            <div class="info-row">
                <strong>Email:</strong>
                <span><?php echo $row["email"]; ?></span>
            </div>

            <div class="info-row">
                <strong>Category:</strong>
                <span><?php echo $row["category"]; ?></span>
            </div>

            <div class="info-row">
                <strong>Children:</strong>
                <span><?php echo $row["children"]; ?></span>
            </div>

            <div class="info-row">
                <strong>Message:</strong>
                <span><?php echo $row["message"]; ?></span>
            </div>

            <div class="info-row">
                <strong>Created At:</strong>
                <span><?php echo $row["created_at"]; ?></span>
            </div>

            <a href="help_requests.php" class="back-help-btn">
                ← Back to Help Requests
            </a>

        </div>

    </div>

</body>

</html>