<?php
$servername = "localhost";  // XAMPP ke liye by default localhost
$username = "root";         // XAMPP me default user "root" hota hai
$password = "";             // Default password blank hota hai
$dbname = "portfolio_db";   // <-- apna database ka naam yaha daalo

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
