<?php
$host = "sql105.infinityfree.com";
$user = "if0_41742987";
$pass = "Saurabhpandey16";
$db   = "if0_41742987_myportfolio";

// Connection create karein
$conn = new mysqli($host, $user, $pass, $db);

// Check karein connection sahi hai ya nahi
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>