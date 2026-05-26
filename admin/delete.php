<?php
// Database connection details
$server   = "localhost";
$db_user  = "root";
$db_pass  = "";
$database = "student"; // change to your database name

// Get id from URL
$id = $_GET['id'];

// Connect to database
$conn = mysqli_connect($server, $db_user, $db_pass, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Delete query
$sql = "DELETE FROM image1 WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
 
if ($result) {
    header("Location: validation.php");
    exit;
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>