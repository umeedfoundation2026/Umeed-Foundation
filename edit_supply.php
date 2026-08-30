<?php

include("db.php");

if (!isset($_GET['id'])) {
    echo "Invalid supply ID.";
    exit;
}

$id = $_GET['id'];


// Update record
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


    $sql = "UPDATE supplies SET
            item_name = '$item_name',
            category = '$category',
            available = '$available',
            required = '$required',
            supplier = '$supplier',
            source = '$source',
            date_received = '$date_received',
            status = '$status',
            description = '$description'
            WHERE id = $id";


    if (mysqli_query($conn, $sql)) {

        header("Location: volunteer.php");
        exit;

    } else {

        echo "Error: " . mysqli_error($conn);

    }
}


// Get existing supply information

$sql = "SELECT * FROM supplies WHERE id = $id";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {

    $row = mysqli_fetch_assoc($result);

} else {

    echo "Supply record not found.";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Supply | Umeed Foundation</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="admin-page">

        <div class="admin-header">

            <span>UMEED FOUNDATION</span>

            <h1>Edit Supply</h1>

            <p>Update Supply Information</p>

        </div>


        <div class="admin-table-container">

            <form method="post">


                <p>
                    <strong>Item Name</strong>
                </p>

                <input
                    type="text"
                    name="item_name"
                    value="<?php echo $row['item_name']; ?>"
                    required
                >


                <p>
                    <strong>Category</strong>
                </p>

                <select name="category" required>

                    <option value="food"
                        <?php if ($row['category'] == 'food') echo 'selected'; ?>>
                        Food
                    </option>

                    <option value="clothing"
                        <?php if ($row['category'] == 'clothing') echo 'selected'; ?>>
                        Clothing
                    </option>

                    <option value="education"
                        <?php if ($row['category'] == 'education') echo 'selected'; ?>>
                        Education
                    </option>

                    <option value="hygiene"
                        <?php if ($row['category'] == 'hygiene') echo 'selected'; ?>>
                        Hygiene
                    </option>

                    <option value="other"
                        <?php if ($row['category'] == 'other') echo 'selected'; ?>>
                        Other
                    </option>

                </select>


                <p>
                    <strong>Quantity Available</strong>
                </p>

                <input
                    type="number"
                    name="available"
                    value="<?php echo $row['available']; ?>"
                    min="0"
                    required
                >


                <p>
                    <strong>Quantity Required</strong>
                </p>

                <input
                    type="number"
                    name="required"
                    value="<?php echo $row['required']; ?>"
                    min="0"
                    required
                >


                <p>
                    <strong>Supplier</strong>
                </p>

                <input
                    type="text"
                    name="supplier"
                    value="<?php echo $row['supplier']; ?>"
                    required
                >


                <p>
                    <strong>Supply Source</strong>
                </p>

                <input
                    type="text"
                    name="source"
                    value="<?php echo $row['source']; ?>"
                    required
                >


                <p>
                    <strong>Date Received</strong>
                </p>

                <input
                    type="date"
                    name="date_received"
                    value="<?php echo $row['date_received']; ?>"
                    required
                >


                <p>
                    <strong>Status</strong>
                </p>

                <select name="status" required>

                    <option value="available"
                        <?php if ($row['status'] == 'available') echo 'selected'; ?>>
                        Available
                    </option>

                    <option value="low_stock"
                        <?php if ($row['status'] == 'low_stock') echo 'selected'; ?>>
                        Low Stock
                    </option>

                    <option value="needed"
                        <?php if ($row['status'] == 'needed') echo 'selected'; ?>>
                        Need Supply
                    </option>

                </select>


                <p>
                    <strong>Description</strong>
                </p>

                <textarea
                    name="description"
                    rows="5"
                ><?php echo $row['description']; ?></textarea>


                <br><br>

                <button type="submit">
                    Update Supply
                </button>

                <a href="volunteer.php">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</body>

</html>