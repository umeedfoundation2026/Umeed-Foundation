<?php

include("db.php");

$sql = "SELECT * FROM help_requests ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Help Requests | Umeed Foundation</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .back-help-btn {
    display: inline-block;
    margin-top: 25px;
    padding: 12px 24px;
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


.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.action-buttons a {
    display: inline-block;
    padding: 7px 12px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

.view-btn {
    background: #2f80c0;
    color: white;
}

.edit-btn {
    background: #d39b18;
    color: white;
}

.delete-btn {
    background: #d9534f;
    color: white;
}

.view-btn:hover,
.edit-btn:hover,
.delete-btn:hover {
    opacity: 0.8;
}

     </style>

</head>

<body>

    <div class="admin-page">

        <div class="admin-header">

            <span>UMEED FOUNDATION</span>

            <h1>Help Requests</h1>

            <p>
                Admin Panel — Submitted Help Requests
            </p>

        </div>


        <div class="admin-table-container">

            <table class="admin-table">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Category</th>
                        <th>Children</th>
                        <th>Message</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>

                </thead>


                <tbody>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td><?php echo $row["id"]; ?></td>

                        <td><?php echo $row["full_name"]; ?></td>

                        <td><?php echo $row["phone"]; ?></td>

                        <td><?php echo $row["email"]; ?></td>

                        <td><?php echo $row["category"]; ?></td>

                        <td><?php echo $row["children"]; ?></td>

                        <td><?php echo $row["message"]; ?></td>

                        <td><?php echo $row["created_at"]; ?></td>

                        <td class="action-buttons">

    <a href="view_help.php?id=<?php echo $row['id']; ?>" class="view-btn">
        View
    </a>

    <a href="edit_help.php?id=<?php echo $row['id']; ?>" class="edit-btn">
        Edit
    </a>

    <a href="delete_help.php?id=<?php echo $row['id']; ?>" 
       class="delete-btn"
       onclick="return confirm('Are you sure you want to delete this request?');">
        Delete
    </a>

</td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

            <a href="get-help.php" class="back-help-btn">← Back to Get Help</a>

        </div>

    </div>

</body>

</html>