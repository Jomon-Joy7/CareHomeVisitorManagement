<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require "database.php";

// Register visitor
if (isset($_POST["submit"])) {

    $name = $_POST["name"];
    $resident = $_POST["resident"];
    $phone = $_POST["phone"];

    $sql = "INSERT INTO visitors (visitor_name, resident_name, phone)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $resident, $phone);

    if ($stmt->execute()) {
        echo "Visitor registered successfully!";
    } else {
        echo "Error registering visitor";
    }
}

// Get all visitors
$result = $conn->query("SELECT * FROM visitors");

?>


<!DOCTYPE html>
<html>
<head>
    <title>Visitor Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Visitor Registration</h1>

    <form method="POST">

        Visitor Name:
        <input type="text" name="name" required>

        <br><br>

        Resident Name:
        <input type="text" name="resident" required>

        <br><br>

        Phone Number:
        <input type="text" name="phone">

        <br><br>

        <button type="submit" name="submit">Register</button>

    </form>

    <h2>Registered Visitors</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Visitor Name</th>
            <th>Resident Name</th>
            <th>Phone Number</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>

            <td><?php echo $row["visitor_id"]; ?></td>
            <td><?php echo htmlspecialchars($row["visitor_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["resident_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["phone"]); ?></td>
        </tr>

        <?php } ?>

    </table>

    <br>

    <a href="index.php">Back to Dashboard</a>

</body>
</html>
