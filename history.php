<?php

require "database.php";

// Get all visitor records
$result = $conn->query("SELECT * FROM entry_records");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Visitor History</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Visitor History</h1>

    <br>

    <h2>All Visitor Records</h2>
    
    <br>

    <table style="border-spacing: 30px 0;">

        <tr>
            <th>Record ID</th>
            <th>Visitor ID</th>
            <th>Entry Time</th>
            <th>Exit Time</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>

            <td><?php echo $row["record_id"]; ?></td>

            <td><?php echo $row["visitor_id"]; ?></td>

            <td><?php echo $row["entry_time"]; ?></td>

            <td>
                <?php
                if ($row["exit_time"] == NULL) {
                    echo "Still Inside";
                } else {
                    echo $row["exit_time"];
                }
                ?>
            </td>

        </tr>

        <?php } ?>

    </table>

    <br>

    <a href="index.php">Back to Dashboard</a>

</body>
</html>
