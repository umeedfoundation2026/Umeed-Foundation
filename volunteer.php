<?php

include("db.php");

$sql = "SELECT * FROM supplies ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Volunteer | Umeed Foundation</title>

    <link rel="stylesheet" href="style.css">
    <style>
        
        /* =========================
   SUPPLY TABLE ACTION BUTTONS
========================= */

.action-buttons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    white-space: nowrap;
}


/* Common Button Style */

.action-buttons a {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
    border: 1px solid transparent;
    transition: 0.3s ease;
}


/* VIEW BUTTON */

.view-btn {
    background: #2f80c0;
    color: #ffffff;
    border-color: #2f80c0;
}

.view-btn:hover {
    background: #1f5f8b;
    border-color: #1f5f8b;
    color: #ffffff;
}


/* EDIT BUTTON */

.edit-btn {
    background: #f2c14e;
    color: #123b5d;
    border-color: #f2c14e;
}

.edit-btn:hover {
    background: #d9a82f;
    border-color: #d9a82f;
    color: #123b5d;
}


/* DELETE BUTTON */

.delete-btn {
    background: #d9534f;
    color: #ffffff;
    border-color: #d9534f;
}

.delete-btn:hover {
    background: #b52b27;
    border-color: #b52b27;
    color: #ffffff;
}







    </style>

</head>

<body>

    <!-- HEADER -->

    <header class="header">

        <div class="logo">

            <div class="logo-circle">U</div>

            <div class="logo-text">

                <h2>Umeed Foundation</h2>

                <span>Hope for Every Child</span>

            </div>

        </div>


        <nav class="navbar">

            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="programs.php">Programs</a>
            <a href="gallery.php">Gallery</a>
            <a href="get-help.php">Get Help</a>
            <a href="volunteer.php" class="active">Volunteer</a>
            <a href="contact.php">Contact</a>
            <a href="login.php">Login</a>

        </nav>

    </header>


    <!-- HERO -->

    <section class="volunteer-hero">

        <div class="volunteer-hero-content">

            <span>VOLUNTEER & SUPPORT</span>

            <h1>Supplies & Support Management</h1>

            <p>
                Help us manage the supplies needed for children
                and families supported by Umeed Foundation.
            </p>

        </div>

    </section>


    <!-- SUPPLY FORM -->

    <section class="supply-section">

        <div class="section-heading">

            <span>ADD SUPPLY</span>

            <h2>Supply Information</h2>

            <p>
                Enter the details of supplies received or required.
            </p>

        </div>


        <div class="supply-form-container">

            <form action="save_supply.php" method="post" class="supply-form">


                <!-- Item & Category -->

                <div class="form-row">

                    <div class="form-group">

                        <label for="item_name">
                            Item Name
                        </label>

                        <input
                            type="text"
                            id="item_name"
                            name="item_name"
                            placeholder="Enter item name"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="category">
                            Category
                        </label>

                        <select
                            id="category"
                            name="category"
                            required
                        >

                            <option value="">
                                Select category
                            </option>

                            <option value="food">
                                Food
                            </option>

                            <option value="clothing">
                                Clothing
                            </option>

                            <option value="education">
                                Education
                            </option>

                            <option value="hygiene">
                                Hygiene
                            </option>

                            <option value="other">
                                Other
                            </option>

                        </select>

                    </div>

                </div>


                <!-- Quantity -->

                <div class="form-row">

                    <div class="form-group">

                        <label for="available">
                            Quantity Available
                        </label>

                        <input
                            type="number"
                            id="available"
                            name="available"
                            min="0"
                            placeholder="Available quantity"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="required">
                            Quantity Required
                        </label>

                        <input
                            type="number"
                            id="required"
                            name="required"
                            min="0"
                            placeholder="Required quantity"
                            required
                        >

                    </div>

                </div>


                <!-- Supplier & Source -->

                <div class="form-row">

                    <div class="form-group">

                        <label for="supplier">
                            Supplier
                        </label>

                        <input
                            type="text"
                            id="supplier"
                            name="supplier"
                            placeholder="Supplier name"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="source">
                            Supply Source
                        </label>

                        <input
                            type="text"
                            id="source"
                            name="source"
                            placeholder="Where did it come from?"
                            required
                        >

                    </div>

                </div>


                <!-- Date & Status -->

                <div class="form-row">

                    <div class="form-group">

                        <label for="date_received">
                            Date Received
                        </label>

                        <input
                            type="date"
                            id="date_received"
                            name="date_received"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="status">
                            Status
                        </label>

                        <select
                            id="status"
                            name="status"
                            required
                        >

                            <option value="">
                                Select status
                            </option>

                            <option value="available">
                                Available
                            </option>

                            <option value="low_stock">
                                Low Stock
                            </option>

                            <option value="needed">
                                Need Supply
                            </option>

                        </select>

                    </div>

                </div>


                <!-- Description -->

                <div class="form-group">

                    <label for="description">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Add any additional information..."
                    ></textarea>

                </div>


                <button
                    type="submit"
                    class="supply-submit-btn"
                >
                    Add Supply
                </button>

            </form>

        </div>

    </section>


    <!-- SUPPLY TABLE -->

    <section class="inventory-section">

        <div class="section-heading">

            <span>SUPPLY RECORDS</span>

            <h2>Supplies Overview</h2>

            <p>
                View and manage supply information.
            </p>

        </div>


        <div class="inventory-table-container">

            <table class="inventory-table">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Available</th>
                        <th>Required</th>
                        <th>Supplier</th>
                        <th>Source</th>
                        <th>Date Received</th>
                        <th>Status</th>
                        <th>Actions</th>

                    </tr>

                </thead>


                <tbody>

                    <!-- Demo Row -->
                    <?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['item_name']; ?></td>

    <td><?php echo $row['category']; ?></td>

    <td><?php echo $row['available']; ?></td>

    <td><?php echo $row['required']; ?></td>

    <td><?php echo $row['supplier']; ?></td>

    <td><?php echo $row['source']; ?></td>

    <td><?php echo $row['date_received']; ?></td>

    <td><?php echo $row['status']; ?></td>

    <td class="action-buttons">

        <a href="view_supply.php?id=<?php echo $row['id']; ?>" class="view-btn">
            View
        </a>

        <a href="edit_supply.php?id=<?php echo $row['id']; ?>" class="edit-btn">
            Edit
        </a>

        <a href="delete_supply.php?id=<?php echo $row['id']; ?>"
           class="delete-btn"
           onclick="return confirm('Are you sure you want to delete this supply?');">
            Delete
        </a>

    </td>

</tr>

<?php
    }

} else {
?>

<tr>

    <td colspan="10">
        No supply records found.
    </td>

</tr>

<?php
}
?>
    

                           

                </tbody>

            </table>

        </div>

    </section>


    <!-- FOOTER -->

    <footer class="footer">

        <div class="footer-content">

            <div class="footer-about">

                <h3>Umeed Foundation</h3>

                <p>
                    Creating hope, supporting children
                    and building a better future.
                </p>

            </div>


            <div class="footer-links">

                <a href="index.php">Home</a>
                <a href="about.php">About Us</a>
                <a href="programs.php">Programs</a>
                <a href="gallery.php">Gallery</a>
                <a href="get-help.php">Get Help</a>
                <a href="volunteer.php">Volunteer</a>
                <a href="contact.php">Contact</a>
                <a href="login.php">Login</a>

            </div>

        </div>


        <div class="footer-bottom">

            <p>
                © 2026 Umeed Foundation. All Rights Reserved.
            </p>

        </div>

    </footer>


</body>

</html>