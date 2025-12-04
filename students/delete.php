<?php
require_once "../config/db.php";


// Check valid ID
if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = $_GET['id'];

// Delete query
$sql = "DELETE FROM students WHERE id = $id";

if ($conn->query($sql)) {
    header("Location: list.php?msg=deleted");
    exit;
} else {
    echo "Delete Failed: " . $conn->error;
}
?>
