<?php

$host = "sql312.infinityfree.com";
$username = "if0_43543418";
$password = "*********";
$database = "if0_43543418_carehome_db";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed");
}

?>


