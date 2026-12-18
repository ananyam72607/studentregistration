<?php
// Local XAMPP settings. Update these details if your hosting provider gives
// different database credentials.
$conn = mysqli_connect("localhost", "root", "", "Ananya");

if (!$conn) {
    die("Database connection failed. Check the settings in db.php.");
}

mysqli_set_charset($conn, "utf8mb4");
?>
