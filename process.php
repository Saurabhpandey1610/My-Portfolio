<?php
// --- CONFIGURATION START (No separate file needed now) ---
$host = "localhost";
$user = "root";
$pass = "";
$db   = "portfolio_db";

// Database se connect karein
$conn = new mysqli($host, $user, $pass, $db);

// Check karein connection sahi hai ya nahi
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
// --- CONFIGURATION END ---

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Data ko sanitize karein (Security)
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Check karein ki fields khali na hon
    if (!empty($name) && !empty($email) && !empty($message)) {
        
        // SQL Query
        $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";

        if ($conn->query($sql)) {
            echo "Success";
        } else {
            echo "Database Error: " . $conn->error;
        }
    } else {
        echo "Error: Please fill all fields.";
    }
}

$conn->close();
?>