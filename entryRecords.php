
<?php

require "database.php";

// Check in visitor
if (isset($_POST["submit"])) {

    $id = $_POST["visitor_id"];

    $sql = "INSERT INTO entry_records (visitor_id)
            VALUES (?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Visitor checked in successfully!";
    } else {
        echo "Error checking in visitor";
    }
}

// Check out visitor
if (isset($_POST["checkout"])) {

    $record_id = $_POST["record_id"];

    $sql = "UPDATE entry_records
            SET exit_time = NOW()
            WHERE record_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $record_id);

    if ($stmt->execute()) {
        echo "Visitor checked out successfully!";
    } else {
        echo "Error checking out visitor";
    }
}

// Get all visitors
$result = $conn->query("SELECT * FROM visitors");

// Get current visitors
$records = $conn->query("SELECT * FROM entry_records WHERE exit_time IS NULL");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Visitor Check In</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Visitor Check In</h1>

    <form method="POST">

        <label>Select Visitor:</label>

        <select name="visitor_id" required>

            <option value="">Select Visitor</option>

            <?php while ($row = $result->fetch_assoc()) { ?>

                <option value="<?php echo $row["visitor_id"]; ?>">
                    <?php echo htmlspecialchars($row["visitor_name"]); ?>
                </option>

            <?php } ?>

        </select>

        <br><br>

        <button type="submit" name="submit">Check In</button>

    </form>

    <br>

    <h2>Current Visitors</h2>

    <table style="border-spacing: 15px 0;">

        <tr>
            <th style="padding-right: 30px;">Record ID</th>
            <th style="padding-right: 30px;">Visitor ID</th>
            <th>Entry Time</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $records->fetch_assoc()) { ?>

            <tr>
                <td><?php echo $row["record_id"]; ?></td>
                <td><?php echo $row["visitor_id"]; ?></td>
                <td><?php echo $row["entry_time"]; ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="record_id"
                               value="<?php echo $row["record_id"]; ?>">

                        <button type="submit" name="checkout">
                            Check Out
                        </button>
                    </form>
                </td>
            </tr>

        <?php } ?>

    </table>

    <br>

    <a href="index.php">Back to Dashboard</a>

</body>
</html>
Z