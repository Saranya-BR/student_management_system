<?php
$host = "localhost";      // WAMP default
$user = "root";           // default user
$pass = "";               // default password empty
$dbname = "trainee_db";   // your database name

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>
