<?php

include("db.php");

if (!isset($_GET["id"])) {
    echo "Invalid request.";
    exit;
}

$id = (int) $_GET["id"];


// Fetch existing data
$sql = "SELECT * FROM help_requests WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) != 1) {
    echo "Help request not found.";
    exit;
}

$row = mysqli_fetch_assoc($result);


// Update Data
if (isset($_POST["update"])) {

    $full_name = mysqli_real_escape_string($conn, $_POST["full_name"]);
    $phone = mysqli_real_escape_string($conn, $_POST["phone"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $category = mysqli_real_escape_string($conn, $_POST["category"]);
    $children = mysqli_real_escape_string($conn, $_POST["children"]);
    $message = mysqli_real_escape_string($conn, $_POST["message"]);


    $update_sql = "UPDATE help_requests SET
        full_name = '$full_name',
        phone = '$phone',
        email = '$email',
        category = '$category',
        children = '$children',
        message = '$message'
        WHERE id = $id";


    if (mysqli_query($conn, $update_sql)) {

        // Update کے بعد سیدھا Admin Panel
        header("Location: help_requests.php");
        exit;

    } else {

        echo "Update failed: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Help Request | Umeed Foundation</title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5fbff;
            color: #17324d;
        }


        .edit-page {
            min-height: 100vh;
            padding: 50px 20px;
        }


        .edit-container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 40px;
            border-radius: 15px;

            box-shadow:
                0 8px 25px rgba(13, 49, 80, 0.12);
        }


        .edit-container h1 {
            text-align: center;
            color: #0d3150;
            margin-bottom: 30px;
        }


        .form-group {
            margin-bottom: 18px;
        }


        .form-group label {
            display: block;
            margin-bottom: 7px;

            font-weight: bold;
            color: #0d3150;
        }


        .form-group input,
        .form-group textarea {

            width: 100%;

            padding: 11px;

            border: 1px solid #c9dce7;

            border-radius: 6px;

            font-size: 15px;

            font-family: Arial, sans-serif;
        }


        .form-group input:focus,
        .form-group textarea:focus {

            outline: none;

            border-color: #2f80c0;

            box-shadow:
                0 0 0 2px rgba(47, 128, 192, 0.10);
        }


        /* ID اور Created At */

        .readonly-value {

            width: 100%;

            padding: 11px;

            background: #eef5f9;

            border: 1px solid #c9dce7;

            border-radius: 6px;

            font-size: 15px;

            color: #17324d;
        }


        .form-group textarea {

            min-height: 120px;

            resize: vertical;
        }


        .button-area {

            margin-top: 25px;

            display: flex;

            gap: 10px;

            flex-wrap: wrap;
        }


        .update-btn {

            border: none;

            padding: 12px 25px;

            background: #2f80c0;

            color: white;

            border-radius: 6px;

            font-weight: bold;

            cursor: pointer;

            font-size: 15px;

            transition: 0.3s;
        }


        .update-btn:hover {

            background: #174a73;

            transform: translateY(-2px);
        }


        .back-btn {

            display: inline-block;

            padding: 12px 25px;

            background: #d39b18;

            color: white;

            text-decoration: none;

            border-radius: 6px;

            font-weight: bold;

            transition: 0.3s;
        }


        .back-btn:hover {

            background: #a8780e;

            transform: translateY(-2px);
        }


        /* Mobile */

        @media (max-width: 600px) {

            .edit-container {

                padding: 25px 20px;
            }

            .button-area {

                flex-direction: column;
            }

            .update-btn,
            .back-btn {

                width: 100%;

                text-align: center;
            }
        }

    </style>

</head>


<body>


<div class="edit-page">


    <div class="edit-container">


        <h1>Edit Help Request</h1>


        <form method="POST">


            <!-- ID -->

            <div class="form-group">

                <label>ID</label>

                <div class="readonly-value">

                    <?php
                    echo htmlspecialchars($row["id"]);
                    ?>

                </div>

            </div>


            <!-- Full Name -->

            <div class="form-group">

                <label>Full Name</label>

                <input
                    type="text"
                    name="full_name"
                    value="<?php echo htmlspecialchars($row["full_name"]); ?>"
                    required
                >

            </div>


            <!-- Phone -->

            <div class="form-group">

                <label>Phone</label>

                <input
                    type="text"
                    name="phone"
                    value="<?php echo htmlspecialchars($row["phone"]); ?>"
                    required
                >

            </div>


            <!-- Email -->

            <div class="form-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    value="<?php echo htmlspecialchars($row["email"]); ?>"
                    required
                >

            </div>


            <!-- Category -->

            <div class="form-group">

                <label>Category</label>

                <input
                    type="text"
                    name="category"
                    value="<?php echo htmlspecialchars($row["category"]); ?>"
                    required
                >

            </div>


            <!-- Children -->

            <div class="form-group">

                <label>Children</label>

                <input
                    type="text"
                    name="children"
                    value="<?php echo htmlspecialchars($row["children"]); ?>"
                    required
                >

            </div>


            <!-- Message -->

            <div class="form-group">

                <label>Message</label>

                <textarea
                    name="message"
                    required
                ><?php echo htmlspecialchars($row["message"]); ?></textarea>

            </div>


            <!-- Created At -->

            <div class="form-group">

                <label>Created At</label>

                <div class="readonly-value">

                    <?php
                    echo htmlspecialchars($row["created_at"]);
                    ?>

                </div>

            </div>


            <!-- Buttons -->

            <div class="button-area">


                <button
                    type="submit"
                    name="update"
                    class="update-btn"
                >

                    Update Request

                </button>


                <a
                    href="help_requests.php"
                    class="back-btn"
                >

                    Back to Help Requests

                </a>


            </div>


        </form>


    </div>


</div>


</body>

</html>